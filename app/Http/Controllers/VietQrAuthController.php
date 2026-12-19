<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\LogChiSo;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


/*Chiều đi tới VietQR*/
class VietQrAuthController extends Controller
{
    //
    //Lấy token từ api của VietQR với method POST
    public function getVietQrAccessToken(): string {
        Cache::forget('vietqr_access_token');

        return Cache::remember('vietqr_access_token', now()->addMinutes(50), function () {
            // Nên khai báo trong config/services.php:
            // 'vietqr' => ['username' => env('VIETQR_AUTH_USERNAME'), 'password' => env('VIETQR_AUTH_PASSWORD')]
            $username = config('services.vietqr.username', env('VIETQR_AUTH_USERNAME'));
            $password = config('services.vietqr.password', env('VIETQR_AUTH_PASSWORD'));

            if (empty($username) || empty($password)) {
                throw new \Exception('Thiếu cấu hình VIETQR_AUTH_USERNAME hoặc VIETQR_AUTH_PASSWORD');
            }

            $response = Http::withBasicAuth($username, $password)
                ->acceptJson()
                ->asJson()
                ->post('https://dev.vietqr.org/vqr/api/token_generate', []);

            if ($response->failed()) {
                throw new \Exception('Lấy token VietQR thất bại (HTTP ' . $response->status() . ') - Body: ' . $response->body());
            }

            $data  = $response->json() ?? [];
            $token = $data['access_token'] ?? data_get($data, 'data.access_token');

            if (empty($token)) {
                throw new \Exception('Không tìm thấy access_token trong phản hồi của VietQR');
            }

            Log::info('[VQR] Lấy Token VietQR thành công', [
                'token_preview' => substr($token, 0, 10) . '...',
            ]);

            return $token;
        });
    }


    //Tạo Mã QR bằng api của VietQR
    public function getCustomerQr(Request $request, VietQrAuthController $VQRController){

        $qrEndpoint = 'https://dev.vietqr.org/vqr/api/qr/generate-customer';
                     
        $info = [       //info : NganHanginfo + DonHanginfo + optional của vietqr
            'bankCode'     => $request->input('bankCode', 'BIDV'),
            'bankAccount'  => $request->input('bankAccount', '8910920473'),
            'userBankName' => $request->input('userBankName', 'LE HOANG PHUC'),
            'amount'       => (string) $request->input('amount', '10000'),
            'content'      => $request->input('content', 'Test Qr'),
            'qrType'       => (int) $request->input('qrType', 0),
            'orderId'      => $request->input('orderId', 'DHTEST'),
            'transType'    => $request->input('transType', 'C'),
            // 'urlLink'      => $request->input('urlLink', 'https://shop-adminmonitor.onrender.com/products'),
        ];

        try {
            $token = $VQRController->getVietQrAccessToken();

            
            $apiStart = hrtime(true);

            //Gọi tới API $qrEndpoint tạo QR với payload là $info bằng METHOD POST
            //Và hứng "data" hoặc {"status" , "message"} vào biến $response
            $response = Http::withToken($token)->acceptJson()->timeout(15)->post($qrEndpoint, $info);

            $apiEnd = hrtime(true);

            if ($response->failed()) {

                return response()->json([
                    'status'       => $response->status(),
                    'message' => 'Gọi API tạo mã QR từ VietQR thất bại', //message nội bộ

                ], $response->status());    //status code từ VietQR
            }

            /*Lấy để cập nhật ngay vào db và js => phục vụ timer đếm ngược*/

            $OrderID = $request->input('orderId');
            app(GiaoDichQRController::class)->capNhat_QR_Time($OrderID);
     
            $Tgian_API_Response_MiliGiay = round(($apiEnd - $apiStart)/1000000 ,2);
            

            //Gán tạm biến hứng response
            $dataObject  = $response->json();

            $ma_tra_cuu_qr = (string) (data_get($dataObject, 'qrCode'));

            session(['maqr_vua_tao' => $ma_tra_cuu_qr]);

            $madh = (string) session('madh_vua_tao','');

            $maNhom = '';
            if($madh !== '') $maNhom = app(LogChiSo::class)->gomMaNhom($madh, $ma_tra_cuu_qr);
       
            // if($ma_tra_cuu_qr !== ''){
            //     app(LogChiSoController::class)->ghiLogChiSo(
            //         $ma_tra_cuu_qr,
            //         'RESPONSE_TIME_VQR_API',
            //         floatval($Tgian_API_Response_MiliGiay),
            //         'MS',
            //         $maNhom,
            //     );
            //    app(LogChiSoController::class)->capNhatLai_LogChiSo_XuLyDonHang($madh, 'TOCDO_XULY_DH', $maNhom);
            // }    
            
            if ($ma_tra_cuu_qr !== '') {
                try {
                    app(LogChiSoController::class)->ghiLogChiSo(
                        $ma_tra_cuu_qr,
                        'RESPONSE_TIME_VQR_API',
                        (float) $Tgian_API_Response_MiliGiay,
                        'MS',
                        $maNhom,
                    );

                    if ($madh !== '') {
                        app(LogChiSoController::class)->capNhatLai_LogChiSo_XuLyDonHang($madh, 'TOCDO_XULY_DH', $maNhom);
                    }
                } catch (\Throwable $e) {
                    Log::error('Lỗi ghi/cập nhật log chỉ số getCustomerQr', [
                        'orderId' => $info['orderId'],
                        'qrCode' => $ma_tra_cuu_qr,
                        'message' => $e->getMessage(),
                    ]);
                }
            }

            return response()->json([
                
                'message' => 'Tạo mã QR thành công', //message nội bộ
                'object'       => $response->json(), // Hứng object trả về
            ], 200);

        } catch (\Throwable $e) {

            Log::error('Lỗi getCustomerQr', [
                'orderId' => $request->input('orderId'),
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Đã xảy ra lỗi hệ thống khi tạo mã QR',
                'object'       => null,
            ], 500);
        }
    }


    public function tokenGenerate(){
        try {
            $token = $this->getVietQrAccessToken();

            return response()->json([
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                    'expires_in' => 300,

            ], 200);
        } catch (\Throwable $e) {
            Log::error('Lỗi lấy token từ VietQR: ' . $e->getMessage());

            return response()->json([
                'error'        => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
   
    
}
