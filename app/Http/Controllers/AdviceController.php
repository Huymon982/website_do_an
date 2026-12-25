<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use App\Services\ChatEndpoint;

class AdviceController extends Controller
{
    public function __invoke(Request $request)
    {
        abort_unless($request->user()->role === 'student', 403);
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1500'],
            'history' => ['sometimes', 'array', 'max:6'],
            'history.*' => ['array:role,content'],
            'history.*.role' => ['required', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:1500'],
            'mode' => ['required', 'in:text,voice'],
        ]);
        $url = config('services.recommendations.endpoint');
        if (!ChatEndpoint::available((string) $url)) {
            return response()->json(['message' => 'Chưa cấu hình AI trên máy chủ.'], 503);
        }
        $prompt = 'Bạn là Chạm, trợ lý tư vấn năng lực, học tập và nghề nghiệp cho sinh viên. Trả lời trực tiếp câu hỏi bằng tiếng Việt, thân thiện và cụ thể. Không yêu cầu làm khảo sát. Không tự nhận đã biết hồ sơ hoặc điểm số. Đề xuất bước thực hành vừa sức. Không yêu cầu thông tin định danh. Dùng văn bản thuần, không HTML hoặc Markdown. ';
        $prompt .= $data['mode'] === 'voice' ? 'Trả lời tự nhiên trong 2 đến 4 câu ngắn để đọc thành tiếng.' : 'Trả lời dưới 100 từ, ngắt đoạn rõ ràng.';
        try {
            $result = ChatEndpoint::send($url, [
                'model' => config('services.recommendations.model'),
                'stream' => false, 'think' => false,
                'format' => ['type'=>'object', 'properties'=>['reply'=>['type'=>'string']],
                    'required'=>['reply'], 'additionalProperties'=>false],
                'options' => ['num_ctx'=>8192, 'num_predict'=>360, 'temperature'=>0.4],
                'messages' => [
                    ['role'=>'system','content'=>$prompt.' Chỉ xuất JSON có trường reply chứa câu trả lời tiếng Việt. /no_think'],
                    ...array_values($data['history'] ?? []),
                    ['role'=>'user','content'=>$data['message']."\n/no_think"],
                ],
            ]);
            $content = $result->json($url === ChatEndpoint::GROQ ? 'choices.0.message.content' : 'message.content');
            $reply = is_string($content) ? (json_decode($content, true)['reply'] ?? null) : null;
            if ($result->successful() && is_string($reply) && filled($reply)) {
                return response()->json(['reply'=>trim($reply)]);
            }
        } catch (ConnectionException) {
            return response()->json(['message'=>'Chưa kết nối được với AI. Hãy thử lại sau ít phút.'], 503);
        }
        return response()->json(['message'=>'Mô hình AI chưa sẵn sàng. Vui lòng thử lại sau.'], 503);
    }
}