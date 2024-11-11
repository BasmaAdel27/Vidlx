<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;
class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

//        Page::create([
//            'user_id'=>1,
//            'title'=>"الرئيسية",
//            'title_en'=>"home",
//            'slug'=>"home",
//            'removable'=>0,
//            'home'=>1
//        ]);
//
//        /*terms*/
//        Page::create([
//            'user_id'=>1,
//            'title'=>"شروط الاستخدام",
//            'title_en'=>"terms",
//            'slug'=>"terms",
//            'removable'=>0
//        ]);

        /*privacy*/
        Page::create([
            'user_id'=>1,
            'title'=>"سياسة الخصوصية",
            'title_en'=>"privacy",
            'slug'=>"privacy",
            'home'=>true,
            'removable'=>'',
            'description'=>' Lorem ipsum dolor sit amet consectetur. Ultrices ut ipsum quam odio suscipit. Amet ipsum viverra nisl massa dolor auctor id scelerisque. Scelerisque pellentesque pretium at hendrerit iaculis. Vestibulum quis neque eget eu. Amet commodo tincidunt tellus augue morbi et proin. Nunc feugiat mi mauris in turpis. Venenatis sed porttitor id pellentesque. Adipiscing nascetur enim iaculis eget rhoncus neque nec. Et imperdiet orci scelerisque leo id. Nibh consequat in dignissim odio. Sit nibh maecenas risus dignissim sodales. Ac senectus at mauris urna habitant tincidunt vitae. Vitae vulputate pellentesque iaculis in ullamcorper pharetra suspendisse sollicitudin amet. At enim ut egestas eu commodo. Quis ac nam urna feugiat rutrum suspendisse felis netus consectetur. Ac tempor massa mauris in. Suscipit tristique nisi volutpat risus pretium eget tincidunt vulputate. Netus aliquet sollicitudin erat turpis lectus tellus. Quis duis dictum sed sociis sed eu amet. Faucibus odio enim sociis lorem posuere ornare. Sit in libero risus neque tortor ullamcorper ipsum. Sed dui tellus sapien aenean. Magna tellus in eu dignissim porta sed. Id ornare senectus hac vitae vivamus. Quis vivamus magna et consectetur sapien magna. Arcu urna elementum gravida viverra tortor metus vel dis purus. Diam gravida faucibus pulvinar. Lorem ipsum dolor sit amet consectetur. Ultrices ut ipsum quam odio suscipit. Amet ipsum viverra nisl massa dolor auctor id scelerisque. Scelerisque pellentesque pretium at hendrerit iaculis. Vestibulum quis neque eget eu. Amet commodo tincidunt tellus augue morbi et proin. Nunc feugiat mi mauris in turpis. Venenatis sed porttitor id pellentesque. Adipiscing nascetur enim iaculis eget rhoncus neque nec. Et imperdiet orci scelerisque leo id. Nibh consequat in dignissim odio. Sit nibh maecenas risus dignissim sodales. Ac senectus at mauris urna habitant tincidunt vitae. Vitae vulputate pellentesque iaculis in ullamcorper pharetra suspendisse sollicitudin amet. At enim ut egestas eu commodo. Quis ac nam urna feugiat rutrum suspendisse felis netus consectetur. Ac tempor massa mauris in. Suscipit tristique nisi volutpat risus pretium eget tincidunt vulputate. Netus aliquet sollicitudin erat turpis lectus tellus. Quis duis dictum sed sociis sed eu amet. Faucibus odio enim sociis lorem posuere ornare. Sit in libero risus neque tortor ullamcorper ipsum. Sed dui tellus sapien aenean. Magna tellus in eu dignissim porta sed. Id ornare senectus hac vitae vivamus. Quis vivamus magna et consectetur sapien magna. Arcu urna elementum gravida viverra tortor metus vel dis purus. Diam gravida faucibus pulvinar. Lorem ipsum dolor sit amet consectetur. Ultrices ut ipsum quam odio suscipit. Amet ipsum viverra nisl massa dolor auctor id scelerisque. Scelerisque pellentesque pretium at hendrerit iaculis. Vestibulum quis neque eget eu. Amet commodo tincidunt tellus augue morbi et proin. Nunc feugiat mi mauris in turpis. Venenatis sed porttitor id pellentesque. Adipiscing nascetur enim iaculis eget rhoncus neque nec. Et imperdiet orci scelerisque leo id. Nibh consequat in dignissim odio. Sit nibh maecenas risus dignissim sodales. Ac senectus at mauris urna habitant tincidunt vitae. Vitae vulputate pellentesque iaculis in ullamcorper pharetra suspendisse sollicitudin amet. At enim ut egestas eu commodo. Quis ac nam urna feugiat rutrum suspendisse felis netus consectetur. Ac tempor massa mauris in. Suscipit tristique nisi volutpat risus pretium eget tincidunt vulputate. Netus aliquet sollicitudin erat turpis lectus tellus. Quis duis dictum sed sociis sed eu amet. Faucibus odio enim sociis lorem posuere ornare. Sit in libero risus neque tortor ullamcorper ipsum. Sed dui tellus sapien aenean. Magna tellus in eu dignissim porta sed. Id ornare senectus hac vitae vivamus. Quis vivamus magna et consectetur sapien magna. Arcu urna elementum gravida viverra tortor metus vel dis purus. Diam gravida faucibus pulvinar. Lorem ipsum dolor sit amet consectetur. Ultrices ut ipsum quam odio suscipit. Amet ipsum viverra nisl massa dolor auctor id scelerisque. Scelerisque pellentesque pretium at hendrerit iaculis. Vestibulum quis neque eget eu. Amet commodo tincidunt tellus augue morbi et proin. Nunc feugiat mi mauris in turpis. Venenatis sed porttitor id pellentesque. Adipiscing nascetur enim iaculis eget rhoncus neque nec. Et imperdiet orci scelerisque leo id. Nibh consequat in dignissim odio. Sit nibh maecenas risus dignissim sodales. Ac senectus at mauris urna habitant tincidunt vitae. Vitae vulputate pellentesque iaculis in ullamcorper pharetra suspendisse sollicitudin amet. At enim ut egestas eu commodo. Quis ac nam urna feugiat rutrum suspendisse felis netus consectetur. Ac tempor massa mauris in. Suscipit tristique nisi volutpat risus pretium eget tincidunt vulputate. Netus aliquet sollicitudin erat turpis lectus tellus. Quis duis dictum sed sociis sed eu amet. Faucibus odio enim sociis lorem posuere ornare. Sit in libero risus neque tortor ullamcorper ipsum. Sed dui tellus sapien aenean. Magna tellus in eu dignissim porta sed. Id ornare senectus hac vitae vivamus. Quis vivamus magna et consectetur sapien magna. Arcu urna
            elementum gravida viverra tortor metus vel dis purus. Diam gravida faucibus pulvinar. '
        ]);

        /*about*/
//        Page::create([
//            'user_id'=>1,
//            'title'=>"معلومات عنا",
//            'title_en'=>"about",
//            'slug'=>"about",
//            'removable'=>0
//        ]);


    }
}
