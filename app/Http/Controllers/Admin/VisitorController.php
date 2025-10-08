<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\WhatsappHelper;
use App\Http\Controllers\Controller;
use App\Models\SessionBooking;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\member;
use App\Models\Attend;
use Str;
use Session;
use Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PDF;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;

use App\Services\OutlookOAuthService;
class VisitorController extends Controller
{
    public function index($type){
        return view('admin.visitor.index',compact('type'));
    }

    public function showVisitors(){
        return view('admin.visitor.show');
    }

    public function showWinners(){
        return view('admin.visitor.winners');
    }

    public function indexExheb(){
        return view('admin.exheb.index');
    }

    public function showExheb (){
        return view('admin.exheb.show');
    }
    public function showCompany (){
        return view('admin.visitor.show_company');
    }

    public function print(){
        return view('admin.visitor.print');
    }

    public function printBadge($code,$qrcode){
        $member = member::where('code', $code)->first();
        $withImage = 1;
        if ($member)
            return view('badge', compact('member','qrcode','withImage'));
        else
            return 'This Link Unavailable';
//        $visitor = member::where('code',$code)->get()->first();
//
//        return view('printBadge',["visitor"=>$visitor,"withImage"=>$withImage]);
    }

    public function store(Request $request){

       $validated = $request->validate([
        'name'   => 'required|string|max:255',
        'email'  => [
            'required',
            'email',
            Rule::unique('members')->where(function ($query) use ($request) {
                return $query->where('type',$request->type);
            }),
        ],
        'mobile' => [
            'required',
            'string',
            'min:8',
            'max:20',
            Rule::unique('members')->where(function ($query) use ($request) {
                return $query->where('type', $request->type);
            }),
        ],
        'city'   => 'required|string|max:100',
    ], [
        'name.required'   => 'الاسم الكامل مطلوب',
        'email.required'  => 'البريد الإلكتروني مطلوب',
        'email.email'     => 'يجب إدخال بريد إلكتروني صحيح',
        'email.unique'    => 'هذا البريد الإلكتروني مسجل مسبقاً لهذا النوع',
        'mobile.required' => 'رقم الجوال مطلوب',
        'mobile.unique'   => 'رقم الجوال مسجل مسبقاً لهذا النوع',
        'city.required'   => 'المدينة مطلوبة',
        'type.required'   => 'نوع العضو مطلوب',
    ]);

        $qrcode = member::max('qrcode');
        $qrcode = $qrcode ? ($qrcode +1) : 100000;

        $member = member::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'mobile'=>$request->mobile,
            'city'=>$request->type == 1 ? "جدة" : "الرياض",
            'type'=>$request->type,
            'qrcode'=>$qrcode,
            'code'=>time() . Str::random(30),
            'source' => 'admin',

        ]);

        \Storage::disk('public')->put('qrcode/'.$member->id.$qrcode.'.png',base64_decode(\DNS2D::getBarcodePNG((string)$member->qrcode , 'QRCODE',3,3,array(0 ,0 ,0))));

        if ($member->email) {

            $accessToken = OutlookOAuthService::getAccessToken();
            config(['mail.mailers.smtp.password' => $accessToken]);

            Mail::send('email.invitation', ['member' => $member], function ($m) use ($member) {
                $m->to($member->email)
                ->subject('تسجيلك مؤكد لمعرض مسيرتنا للجامعات الاسترالية 2025 .. ننتظر جيتك');
            });
        }


        return redirect()->back()->with('success','تمت التسجيل بنجاح');

    }

    public function storeExheb(Request $request){
        $code = Str::random(40);
        $newmember = member::create([
            'name' => $request->name,
            'badgeName' => $request->name,
            'mobile' => '-',
            'email' => $code,
            'type' => $request->type,
            'badgeSide' => $request->company,
            'badgeJob' => $request->position,
            'nationality' => '-',
            'address' => $request->country,
            'howYouKnow' => '-',
            'member' => '-',
            'inBahreen' => '-',
            'code' => $code,
            'qrcode' => random_int(100000, 999999)
        ]);

        if($newmember)
            return $newmember;

        return false;
    }

   public function rememmberInvitation($id){

        $member = member::find($id);
        if(!$member)
            return redirect()->back()->with('error','غير موجود');


        $data = [
            'memberEmail' => $member->email,
            'code' => $member->code,
            'id' => $member->id,
            'name' => $member->name,
            'member'=>$member,
            'lang' => 'ar',
        ];
        Mail::send('email.rememmber-invitation', $data, function ($m) use ($data) {
            $m->to($data['memberEmail'])->subject('تذكير  حضور حفل تدشين مؤسسة كيان غير الربحية');
            $m->embed(public_path('img2.jpeg'));
            $m->embed(public_path('img1.png'));
        });


        $text = 'السلام عليكم ورحمة الله وبركاته،';
        $text .= ' \n \n';
        $text .= 'السيد/ة '.$member->name.'،تحية طيبة وبعد،،';
        $text .= ' \n \n';
        $text .= 'نود تذكيركم بدعوتنا لكم لحضور حفل تدشين مؤسسة كيان الأهلية غير الربحية.';
        $text .= ' \n \n';
        $text .= 'حضوركم يشرفنا ويسعدنا، ومشاركتكم تعني لنا الكثير. بانتظاركم بكل ترحيب وتقدير.';
        $text .= ' \n \n';
        $text .= 'تفاصيل الحفل:-';
        $text .= ' \n';
        $text .= '•	التاريخ: يوم الأربعاء الموافق ٣٠ أبريل ٢٠٢٥م';
        $text .= ' \n ';
        $text .= '•	التوقيت: ٦:٠٠ مساءً';
        $text .= ' \n';
        $text .= '• الموقع: https://maps.app.goo.gl/Tv1GUnrMoLsFHi8r6?g_st=ic';
        $text .= ' \n \n';
        $text .= 'كما نود إبلاغكم بأنه عند وصولكم إلى الفندق، سيتم توفير خدمة وقوف السيارة من قبل فريق التنظيم، حيث سيتولى أحد الأعضاء استلام المركبة وإيقافها نيابةً عنكم بكل عناية واهتمام.';
        $text .= ' \n \n';
        $text .= 'نرجو منكم إبراز رسالة الدعوة عند الوصول، ليتم التعرّف عليكم وتقديم الخدمة بسلاسة، ثم إرشادكم مباشرة إلى موقع الفعالية.';
        $text .= ' \n \n';
        $text .= 'مع خالص التحيات،';
        $text .= ' \n \n';
        $text .= 'مؤسسة كيان الأهلية غير الربحية';

        $attachment1 = url('public/img1.png');
        $attachment2 = url('public/img2.jpeg');


         WhatsappHelper::sendMessage($member->mobile,$text);
        WhatsappHelper::sendImage($member->mobile,$attachment1, '');
        WhatsappHelper::sendImage($member->mobile,$attachment2,'');

            return redirect()->back()->with('success','تمت التذكير بنجاح');
    }

    public function edit($id){
        $member = member::find($id);
        return view('admin.visitor.edit',compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $type=$member->type;

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => [
                'required',
                'email',
                Rule::unique('members')->where(function ($query) use ($request) {
                    return $query->where('type', $request->type);
                })->ignore($member->id),
            ],
            'mobile' => [
                'required',
                'string',
                'min:8',
                'max:20',
                Rule::unique('members')->where(function ($query) use ($request) {
                    return $query->where('type', $request->type);
                })->ignore($member->id),
            ],
        ], [
            'name.required'   => 'الاسم الكامل مطلوب',
            'email.required'  => 'البريد الإلكتروني مطلوب',
            'email.email'     => 'يجب إدخال بريد إلكتروني صحيح',
            'email.unique'    => 'هذا البريد الإلكتروني مسجل مسبقاً لهذا النوع',
            'mobile.required' => 'رقم الجوال مطلوب',
            'mobile.unique'   => 'رقم الجوال مسجل مسبقاً لهذا النوع',
            'type.required'   => 'نوع العضو مطلوب',
        ]);

        // تحديث بيانات العضو
        $member->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'mobile' => $request->mobile,
            'city'   => $request->type == 1 ? "جدة" : "الرياض",
            'type'   => $request->type,
            'source' => 'admin',
        ]);

        if($type != $request->type){
            if ($member->email) {

                  $accessToken = OutlookOAuthService::getAccessToken();

            // تحديث كلمة المرور ديناميكيًا
            config(['mail.mailers.smtp.password' => $accessToken]);
            Mail::send('email.invitation', ['member' => $member], function ($m) use ($member) {
                $m->to($member->email)
                ->subject('تسجيلك مؤكد لمعرض مسيرتنا للجامعات الاسترالية 2025 .. ننتظر جيتك');
            });
        }
        }



        return redirect()->back()->with('success','تم تحديث البيانات بنجاح');
    }


}
