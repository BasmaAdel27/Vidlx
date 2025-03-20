@extends('layouts.admin')
@section('content')
    <style type="text/css">
        .settings-tab-opener {
            /*box-shadow: 0px 6px 12px #ebebeb;*/
            border-radius: 0px;
            cursor: pointer;
            width: 80px;
            height: 45px;
            border-left: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .settings-tab-opener.active {
            box-shadow: 0px 6px 12px #c8e0ff;
            color: #fff;
            background: #2196f3;
        }

        .taber:not(.active) {
            display: none;
        }

    </style>
    <div class="col-12 p-3 row">
        <div class="col-12 p-2 p-lg-4 main-box" style="min-height: 80vh;border-radius:10px">
            <div class="col-12 px-3 pb-3 pt-2">
                <h4 class="font-4">إعدادات الموقع</h4>
            </div>
            <div class="col-12 row">
                <div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener active"
                     data-opentab="general-tab">
                    <span class="fal fa-wrench me-2"></span> عام
                </div>
                {{--			<div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener" data-opentab="appearance-tab">--}}
                {{--				<span  class="fal fa-paint-roller me-2"></span>	مظهر--}}
                {{--			</div>--}}
                <div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener"
                     data-opentab="links-tab">
                    <span class="fal fa-link me-2"></span> روابط
                </div>
                <div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener"
                     data-opentab="strip-tab">
                    <span class="fal fa-link me-2"></span> بوابه الدفع
                </div>
                <div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener"
                     data-opentab="whatsapp-tab">
                    <span class="fal fa-link me-2"></span> خدمة الواتساب
                </div>
               <div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener"
                     data-opentab="messages-tab" style="  width: 18%;">
                	<span  class="fal fa-pager me-2"></span>	إشعارات الواتساب و الايميل
                </div>
                <div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener"
                     data-opentab="minMax-tab"  style="  width: 18%;">
                	<span  class="fal fa-code me-2"></span>	الحد الادنى والاقصى
                </div>
                {{--			<div class="d-flex justify-content-center align-items-center p-0 settings-tab-opener" data-opentab="others-tab">--}}
                {{--				<span  class="fal fa-cogs me-2"></span>	اخرى--}}
                {{--			</div>--}}
            </div>
            <form class="col-12 row " id="validate-form" method="POST" action="{{route('admin.settings.update')}}"
                  enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="col-12 col-lg-8 px-3 py-5">

                    <div class="col-12 row p-0 taber active" id="general-tab">
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                اسم الموقع
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="" name="settings[website_name]" class="form-control"
                                       value="{{$settings['website_name']}}" maxlength="190">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                العنوان
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[address]"
                                          class="form-control">{{$settings['address']}}</textarea>
                            </div>
                        </div>

                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                عن الموقع
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[website_bio]"
                                          class="form-control">{{$settings['website_bio']}}</textarea>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                بريد التواصل
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="email" name="settings[contact_email]" class="form-control"
                                       value="{{$settings['contact_email']}}">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                لوجو الموقع (200*200)
                            </div>
                            <?php
                            $website_logo_setting = \App\Models\Setting::where('key', 'website_logo')->first();

                            ?>


                            <div class="col-12 col-lg-9 px-2">
                                <input type="file" name="settings[website_logo]" class="filepond">
                                <div class="col-12 p-2">
                                    <img src="{{$website_logo_setting->getFirstMediaUrl('website_logo')}}"
                                         style="width:100px;max-height: 100px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                اللوجو عريض (500*200)
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="file" name="settings[website_wide_logo]" class="filepond">
                                <div class="col-12 p-2">
                                    <img src="{{$settings['get_website_wide_logo']}}"
                                         style="width:100px;max-height: 100px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                الصورة المصغرة (50*50)
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="file" name="settings[website_icon]" class="filepond">
                                <div class="col-12 p-2">
                                    <img src="{{$settings['get_website_icon']}}" style="width:100px;max-height: 100px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                وصف صانع المحتوى
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[description_for_creator]" class="form-control"
                                          required>{{$settings['description_for_creator']}}</textarea>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                وصف صاحب العلامه التجاريه
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[description_for_client]" class="form-control"
                                          required>{{$settings['description_for_client']}}</textarea>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                مدة إلغاء الطلب (بالدقائق)
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="number" class="form-control" placeholder="برجاء إدخال المده بالدقائق"
                                       name="settings[duration_to_cancel]" min="1" required
                                       value="{{$settings['duration_to_cancel']}}"></div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                مدة تسليم الفيديو (بالايام)
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="number" class="form-control" placeholder="برجاء إدخال المده بالايام"
                                       name="settings[delivered_time]" min="1" required
                                       value="{{$settings['delivered_time']}}">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                نسبة الريح %
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="number" class="form-control" placeholder="برجاء إدخال نسبه الربح %" min="0"
                                       id="cancel_duration" name="settings[profit_ratio]" required
                                       value="{{$settings['profit_ratio']}}">
                            </div>
                        </div>



                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                رسالة الواجهة
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[intro_message]"
                                          class="form-control editor">{{$settings['intro_message']}}</textarea>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 row p-0 taber" id="appearance-tab">
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                غلاف الموقع (800*500)
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="file" name="settings[website_cover]" class="filepond">
                                <div class="col-12 p-2">
                                    <img src="{{$settings['get_website_cover']}}"
                                         style="width:100px;max-height: 100px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                اللون الرئيسي
                            </div>

                            <div class="col-12 col-lg-9 px-2">
                                <input type="color" name="settings[main_color]" value="{{$settings['main_color']}}"
                                       maxlength="190">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                اللون الفرعي
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="color" name="settings[hover_color]" value="{{$settings['hover_color']}}"
                                       maxlength="190">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                الوضع الليلي في لوحة التحكم
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="settings[dashboard_dark_mode]" value="0">
                                    <input class="form-check-input" type="checkbox" id="DarkModeInput"
                                           name="settings[dashboard_dark_mode]"
                                           {{$settings['dashboard_dark_mode']==1?'checked':""}} value="1">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 row p-0 taber" id="links-tab">
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                رقم الهاتف
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="" name="settings[phone]" class="form-control"
                                       value="{{$settings['phone']}}" maxlength="190">
                            </div>
                        </div>
                        {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                        {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                        {{--	 				رقم الهاتف 2--}}
                        {{--	 			</div>--}}
                        {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                        {{--	 				<input type="" name="settings[phone2]" class="form-control" value="{{$settings['phone2']}}" maxlength="190">--}}
                        {{--	 			</div>--}}
                        {{--	 		</div>--}}
                        {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                        {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                        {{--	 				رقم واتس آب--}}
                        {{--	 			</div>--}}
                        {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                        {{--	 				<input type="" name="settings[whatsapp_phone]" class="form-control" value="{{$settings['whatsapp_phone']}}" >--}}
                        {{--	 			</div>--}}
                        {{--	 		</div>--}}
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                رابط فيس بوك
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="url" name="settings[facebook_link]" class="form-control"
                                       value="{{$settings['facebook_link']}}">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                رابط تويتر
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="url" name="settings[twitter_link]" class="form-control"
                                       value="{{$settings['twitter_link']}}">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                رابط انستجرام
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="url" name="settings[instagram_link]" class="form-control"
                                       value="{{$settings['instagram_link']}}">
                            </div>
                        </div>
                        {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                        {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                        {{--	 				رابط يوتيوب--}}
                        {{--	 			</div>--}}
                        {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                        {{--	 				<input type="url" name="settings[youtube_link]" class="form-control" value="{{$settings['youtube_link']}}" >--}}
                        {{--	 			</div>--}}
                        {{--	 		</div>--}}
                        {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                        {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                        {{--	 				رابط تيلي جرام--}}
                        {{--	 			</div>--}}
                        {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                        {{--	 				<input type="url" name="settings[telegram_link]" class="form-control" value="{{$settings['telegram_link']}}" >--}}
                        {{--	 			</div>--}}
                        {{--	 		</div>--}}
                        {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                        {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                        {{--	 				رابط واتس أب--}}
                        {{--	 			</div>--}}
                        {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                        {{--	 				<input type="url" name="settings[whatsapp_link]" class="form-control" value="{{$settings['whatsapp_link']}}" >--}}
                        {{--	 			</div>--}}
                        {{--	 		</div>--}}
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                رابط تيك توك
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="url" name="settings[tiktok_link]" class="form-control"
                                       value="{{$settings['tiktok_link']}}">
                            </div>
                        </div>
                        {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                        {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                        {{--	 				رابط نفذلي--}}
                        {{--	 			</div>--}}
                        {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                        {{--	 				<input type="url" name="settings[nafezly_link]" class="form-control" value="{{$settings['nafezly_link']}}" >--}}
                        {{--	 			</div>--}}
                        {{--	 		</div>--}}
                        {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}

                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                رابط لينكدان
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="url" name="settings[linkedin_link]" class="form-control"
                                       value="{{$settings['linkedin_link']}}">
                            </div>
                        </div>

                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                كود qr
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="file" name="settings[qr_code]" class="filepond">
                                <div class="col-12 p-2">
                                    <img src="{{ url('storage/'.$settings["qr_code"]) }}" style="width:100px;max-height: 100px;">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-12 row p-0 taber" id="strip-tab">
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                Stripe Key
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[STRIPE_KEY]"
                                          class="form-control">{{$settings['STRIPE_KEY']}}</textarea>
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                Stripe Secret
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[STRIPE_SECRET]"
                                          class="form-control">{{$settings['STRIPE_SECRET']}}</textarea>
                            </div>
                        </div>

                    </div>
                    <div class="col-12 row p-0 taber" id="whatsapp-tab">
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                كود العميل
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[WHATSAPP_CLIENT_ID]"
                                          class="form-control">{{$settings['WHATSAPP_CLIENT_ID']}}</textarea>
                            </div>

                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                مفتاح الوصول
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <textarea name="settings[WHATSAPP_TOKEN]"
                                          class="form-control">{{$settings['WHATSAPP_TOKEN']}}</textarea>
                            </div>
                        </div>

                    </div>
                    <div class="col-12 row p-0 taber" id="minMax-tab">
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                               الحد الادنى للسحب (تحويل البنكي)
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="number" min="0" name="settings[bankTransfer_min]"
                                          class="form-control" value="{{$settings['bankTransfer_min']}}">
                            </div>

                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                الحد الادنى للسحب(عملات رقميه)
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="number" min="0" name="settings[usdt_min]"
                                          class="form-control" value="{{$settings['usdt_min']}}">
                            </div>
                        </div>
                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                الحد الادنى المسموح لسعر الفيديو
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="number" class="form-control" placeholder="الحد الادنى المسموح لسعر الفيديو" min="1"
                                       id="creator_min_price" name="settings[creator_min_price]" required
                                       value="{{$settings['creator_min_price']}}">
                            </div>
                        </div>

                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                                الحد الاقصى المسموح لسعر الفيديو
                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <input type="number" class="form-control" placeholder="برجاء الحد الاقصى المسموح لسعر الفيديو" min="1"
                                       id="cancel_duration" name="settings[creator_max_price]" required
                                       value="{{$settings['creator_max_price']}}">
                            </div>
                        </div>
                    </div>



                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                    {{--	 				رابط جيت هب--}}
                    {{--	 			</div>--}}
                    {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                    {{--	 				<input type="url" name="settings[github_link]" class="form-control" value="{{$settings['github_link']}}" >--}}
                    {{--	 			</div>--}}
                    {{--	 		</div>--}}
                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<br>--}}
                    {{--	 			<hr>--}}
                    {{--	 		</div>--}}
                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                    {{--	 				رابط مخصص 1--}}
                    {{--	 			</div>--}}
                    {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                    {{--	 				<input type="url" name="settings[another_link1]" class="form-control" value="{{$settings['another_link1']}}" >--}}
                    {{--	 			</div>--}}
                    {{--	 		</div>--}}
                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                    {{--	 				رابط مخصص 2--}}
                    {{--	 			</div>--}}
                    {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                    {{--	 				<input type="url" name="settings[another_link2]" class="form-control" value="{{$settings['another_link2']}}" >--}}
                    {{--	 			</div>--}}
                    {{--	 		</div>--}}
                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                    {{--	 				رابط مخصص 3--}}
                    {{--	 			</div>--}}
                    {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                    {{--	 				<input type="url" name="settings[another_link3]" class="form-control" value="{{$settings['another_link3']}}" >--}}
                    {{--	 			</div>--}}
                    {{--	 		</div>--}}

                    	 	<div class="col-12 row p-0 taber" id="messages-tab">

                    	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار ال otp
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[otp_message]" class="form-control" style="min-height: 150px" required>{{$settings['otp_message']}}</input>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				 إشعار تقديم الطلب(لصاحب العلامه التجاريه)
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[createOrder_user]" class="form-control" style="min-height: 150px" required>{{$settings['createOrder_user']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				 إشعار تقديم الطلب( لصانع المحتوى)
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[createOrder_creator]" class="form-control" style="min-height: 150px" required>{{$settings['createOrder_creator']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار قبول الطلب
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[acceptOrder_message]" class="form-control" style="min-height: 150px" required>{{$settings['acceptOrder_message']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار رفض الطلب
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[declineOrder_message]" class="form-control" style="min-height: 150px" required>{{$settings['declineOrder_message']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار إلغاء الطلب
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[cancelOrder_message]" class="form-control" style="min-height: 150px" required>{{$settings['cancelOrder_message']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار إنتهاء الطلب
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[deliveredOrder_message]" class="form-control" style="min-height: 150px" required>{{$settings['deliveredOrder_message']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار تعديل الفيديو
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[editVideo_message]" class="form-control" style="min-height: 150px" required>{{$settings['editVideo_message']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار رفض تعديل الفيديو
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[refused_modification]" class="form-control" style="min-height: 150px" required>{{$settings['refused_modification']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار الطلب لدى المصمم
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[editorOrder_message]" class="form-control" style="min-height: 150px" required>{{$settings['editorOrder_message']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار قبول صانع المحتوى
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[acceptCreator_message]" class="form-control" style="min-height: 150px" required>{{$settings['acceptCreator_message']}}</textarea>
                    	 			</div>
                    	 		</div>
                                <div class="col-12 px-0 d-flex mb-3 row pb-3">
                    	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">
                    	 				إشعار رفض صانع المحتوى
                    	 			</div>
                    	 			<div class="col-12 col-lg-9 px-2">
                    	 				<textarea  name="settings[declineCreator_message]" class="form-control" style="min-height: 150px" required>{{$settings['declineCreator_message']}}</textarea>
                    	 			</div>
                    	 		</div>

                    	 	</div>
                    {{--	 	<div class="col-12 row p-0 taber" id="codes-tab">--}}
                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                    {{--	 				كود الهيدر--}}
                    {{--	 			</div>--}}
                    {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                    {{--	 				<textarea name="settings[header_code]" class="form-control" style="min-height: 200px;text-align: left;direction: ltr;">{{$settings['header_code']}}</textarea>--}}
                    {{--	 			</div>--}}
                    {{--	 		</div>--}}
                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                    {{--	 				كود الفوتر--}}
                    {{--	 			</div>--}}
                    {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                    {{--	 				<textarea name="settings[footer_code]" class="form-control" style="min-height: 200px;text-align: left;direction: ltr;">{{$settings['footer_code']}}</textarea>--}}
                    {{--	 			</div>--}}
                    {{--	 		</div>--}}
                    {{--	 		<div class="col-12 px-0 d-flex mb-3 row pb-3">--}}
                    {{--	 			<div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">--}}
                    {{--	 				ملف robots--}}
                    {{--	 			</div>--}}
                    {{--	 			<div class="col-12 col-lg-9 px-2">--}}
                    {{--	 				<textarea name="settings[robots_txt]" class="form-control" style="min-height: 200px;text-align: left;direction: ltr;">{{$settings['robots_txt']}}</textarea>--}}
                    {{--	 			</div>--}}
                    {{--	 		</div>--}}
                    {{--	 	</div>--}}
                    {{--	 	<div class="col-12 row p-0 taber" id="others-tab">--}}
                    {{--	 	</div>--}}

                    {{--	 </div>--}}

                    <div class="col-12 col-lg-8 px-0 d-flex mb-3 row pb-3">

                        <div class="col-12 px-0 d-flex mb-3 row pb-3">
                            <div class="col-12 col-lg-3 px-2 text-lg-end pt-1 pb-3 pb-lg-0">

                            </div>
                            <div class="col-12 col-lg-9 px-2">
                                <button type="submit" class="btn pb-2 px-4"
                                        style="background: #ffa725;border-radius: 0px;color: #fff ">حفظ التغييرات
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
