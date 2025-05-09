<?php

namespace Database\Seeders;

use App\Jobs\CreateContentbaiVietJob;
use App\Models\BaiViet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BaiVietSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bai_viets')->delete();
        DB::table('bai_viets')->truncate();

        $titles = [
            'Khám phá vẻ đẹp hoang sơ của Bán đảo Sơn Trà',
            'Ẩm thực Đà Nẵng: Hành trình vị giác tuyệt vời',
            'Hội An - Nét cổ kính giữa lòng hiện đại',
            'Vẻ đẹp bình dị của làng chài Nam Ô',
            'Cầu Rồng – Biểu tượng của thành phố đáng sống',
            'Ngũ Hành Sơn – Kỳ quan giữa lòng thành phố',
            'Bảo tàng Chăm: Di sản văn hóa độc đáo',
            'Bãi biển Mỹ Khê – Một trong những bãi biển đẹp nhất thế giới',
            'Chợ Hàn – Thiên đường mua sắm miền Trung',
            'Trải nghiệm du thuyền sông Hàn về đêm',
            'Lễ hội pháo hoa quốc tế – Sắc màu rực rỡ của Đà Nẵng',
            'Thác Hòa Phú Thành – Điểm đến cho người ưa mạo hiểm',
            'Khu du lịch Bà Nà Hills – Tiểu châu Âu giữa lòng Trung Bộ',
            'Ẩn mình giữa thiên nhiên – Hồ Hòa Trung',
            'Đi săn mây trên đỉnh Bạch Mã',
            'Khám phá khu ẩm thực đêm Helio Center',
            'Ngắm Đà Nẵng từ trên cao tại Sun Wheel',
            'Cà phê ven sông Hàn – Trải nghiệm thư giãn cuối tuần',
            'Check-in Cầu Tình Yêu và Cá chép hóa rồng',
            'Đà Nẵng – Nơi hội tụ thiên nhiên, con người và văn hóa',
        ];

        $image = [
            'https://danangbest.com/upload_content/ban-dao-son-tra-da-nang-1.webp',
            'https://vpdt.vietrantour.com.vn/data/upload/2022/0425/mon-ngo-dn-1233.jpg',
            'https://explore.danangairportterminal.vn/vn/wp-content/uploads/2023/07/Untitled-12.jpg',
            'https://dulichvietnam.com.vn/kinh-nghiem/wp-content/uploads/2021/06/nhung-lang-chai-noi-tieng-o-viet-nam-5.jpg',
            'https://sakos.vn/wp-content/uploads/2024/03/cau-rong-da-nang-phat-sang.jpeg',
            'https://static.vinwonders.com/2022/03/ngu-hanh-son-01.jpg',
            'https://reviewvilla.vn/wp-content/uploads/2022/05/Bao_tang_Cham_Da_Nang-3.jpg',
            'https://52hz.vn/wp-content/uploads/2022/07/52hz-bai-bien-my-khe.jpg',
            'https://t2.ex-cdn.com/crystalbay.com/resize/1860x570/files/content/2024/12/18/cho-han-da-nang-1-1531.jpg',
            'https://www.dulichsonghan.net/upload/hinhthem/xemrongphunluaphunnuoctrenduthuyensonghan-6320.jpg',
            'https://file3.qdnd.vn/data/images/0/2024/06/29/upload_2328/0.jpg?dpi=150&quality=100&w=870',
            'https://dulichvn.net/wp-content/uploads/2021/09/truot-thac-tai-hoa-phu-thanh-da-nang.jpeg',
            'https://ezcloud.vn/wp-content/uploads/2024/09/sun-world-ba-na-hills.webp',
            'https://hellodanang.vn/wp-content/uploads/2024/11/ho-hoa-trung-1732120821.jpg',
            'https://khamphahue.com.vn/Portals/0/Medias/Nam2020/T7/Khamphahue_San-may-tren-dinh-bach-ma-1.jpg',
            'https://helio.vn/media/uploads/2023/05/18/to-hop-am-thuc-dem-lon-nhat-dn-13.jpg',
            'https://tophomestay.vn/upload/img/9fba44d71932a89fa06a21703c0bfbed/2021/10/21/vong_quay_mat_troi_sun_wheel_thanh_pho_da_nang_tophomestay_4_1634804601.jpg',
            'https://vcdn1-vnexpress.vnecdn.net/2024/08/24/6-1724504313.jpg?w=460&h=0&q=100&dpr=1&fit=crop&s=ZM2JpOqthBWYL2kV0wVhfw',
            'https://52hz.vn/wp-content/uploads/2022/07/52hz-tuong-ca-chep-hoa-rong.jpg',
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9VclUSIg9O3mKGSpOHktxj6abQmH3iHghWQ&s',
        ];

        foreach ($titles as $key => $title) {
            DB::table('bai_viets')->insert([
                'ten_bai_viet' => $title,
                'slug' => Str::slug($title),
                'hinh_anh' => $image[$key],
            ]);
        }

        $list_bai_viet = BaiViet::get();
        foreach ($list_bai_viet as $bai_viet) {
            CreateContentbaiVietJob::dispatch($bai_viet->ten_bai_viet, $bai_viet->id);
        }
    }
}
