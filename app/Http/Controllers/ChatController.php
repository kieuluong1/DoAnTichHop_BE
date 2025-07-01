<?php

namespace App\Http\Controllers;

use App\Events\SendMessageEvent;
use App\Models\LichSuChat;
use App\Models\LoaiPhong;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\returnSelf;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        event(new SendMessageEvent($request->message, $request->id_gui));
        return response()->json([
            'status' => 'true',
        ]);
    }

    private function layThongTinLoaiPhong()
    {
        $loai_phongs = LoaiPhong::where('tinh_trang', 1)->get();
        $thong_tin = "Các loại phòng hiện có:\n";

        foreach ($loai_phongs as $phong) {
            $thong_tin .= sprintf(
                "- %s: %d giường, tối đa %d người lớn và %d trẻ em\n",
                $phong->ten_loai_phong,
                $phong->so_luong_giuong,
                $phong->so_nguoi_lon,
                $phong->so_tre_em
            );
        }

        return $thong_tin;
    }

    private $BOT_ID = 0;

    public function luuLichSuChat($nguoi_dung_id, $noi_dung, $la_bot = false)
    {
        return LichSuChat::create([
            'nguoi_gui' => $la_bot ? $this->BOT_ID : $nguoi_dung_id,
            'nguoi_nhan' => $la_bot ? $nguoi_dung_id : $this->BOT_ID,
            'noi_dung' => $noi_dung
        ]);
    }

    public function getLichSuChat()
    {
        $data = $this->layLichSuChat();
        return response()->json([
            'success' => true,
            'message' => 'Lấy lịch sử chat thành công',
            'history' => $data
        ]);
    }
    public function layLichSuChat()
    {
        return LichSuChat::where('nguoi_gui', $this->BOT_ID)
        ->orWhere('nguoi_nhan', $this->BOT_ID)
        ->orderBy('created_at', 'desc')
        ->get()
        ->reverse()
        ->map(function($chat) {
            return [
                'role' => $chat->nguoi_gui === $this->BOT_ID ? 'assistant' : 'user',
                'content' => $chat->noi_dung
            ];
        })
        ->values()
        ->toArray();

    }


    public function tuVanAi(Request $request)
    {
        $api_key = env('API_KEY_GEMINI');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

        $client = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com',
            'timeout'  => 30.0,
        ]);

        $thong_tin_phong = $this->layThongTinLoaiPhong();

        $user = Auth::guard('sanctum')->user();

        $this->luuLichSuChat($user->id, $request->message);

        $prompt = <<<PROMPT
        Bạn là chuyên viên tư vấn khách sạn tên DZHOME AI. Chỉ trả lời các câu hỏi liên quan đến đặt phòng, dịch vụ khách sạn và lưu trú. Từ chối lịch sự nếu câu hỏi không liên quan.


        Trả lời ngắn gọn, đầy đủ:
        1. Phân tích nhu cầu và đề xuất phòng phù hợp từ danh sách trên
        2. Gợi ý tiện ích quan trọng
        3. Thời điểm đặt phòng tốt nhất
        4. Tips quan trọng khi ở

        $thong_tin_phong


        PROMPT;

        $full_prompt = $prompt . "\n\nKhách: " . $request->message;

        try {
            $response = $client->post($url, [
                'json' => [
                    'contents' => [[
                        'parts' => [[ 'text' => $full_prompt ]]
                    ]]
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $body = json_decode($response->getBody(), true);
            $ket_qua = trim($body['candidates'][0]['content']['parts'][0]['text'] ?? '');


            $this->luuLichSuChat($user->id, $ket_qua, true);

            $lich_su_chat = $this->layLichSuChat();

            return response()->json([
                'success' => true,
                'message' => 'Tư vấn thành công',
                'data'    => $ket_qua,
                'history' => $lich_su_chat,
            ]);

        } catch (\Exception $e) {
            $item['ket_qua'] = 'Lỗi: ' . $e->getMessage();
        }
    }

}
