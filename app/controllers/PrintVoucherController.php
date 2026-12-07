<?php
/** FR19 - In phiếu từ dữ liệu thật; chỉ ghi yêu cầu mở hộp thoại in, không giả lập trạng thái máy in. */
final class PrintVoucherController
{
    private function allowed(): void { Auth::allow('INPHIEU_THUCHIEN'); }
    private function checkScope(array $voucher): void
    {
        $role=strtoupper(trim((string)(Auth::user()['MaVaiTro']??'')));
        $type=$voucher['type'];$importType=$voucher['head']['LoaiNhap']??'';
        if(($role==='NVKHO_NL' && ($type==='XUAT'||$importType!=='NGUYEN_LIEU')) ||
           ($role==='NVKHO_TP' && $type==='NHAP' && $importType!=='THANH_PHAM')){
            http_response_code(403);exit('Bạn không có quyền in loại phiếu này.');
        }
    }
    public function preview(): void
    {
        $this->allowed();
        $type=trim((string)($_GET['type']??''));$id=trim((string)($_GET['id']??''));
        try{
            $v=(new PrintVoucherModel())->load($type,$id);
            if(!$v){http_response_code(404);exit('Dữ liệu phiếu không tồn tại');}
            $this->checkScope($v);
            if(empty($_SESSION['csrf_print_voucher']))$_SESSION['csrf_print_voucher']=bin2hex(random_bytes(32));
            $csrf=$_SESSION['csrf_print_voucher'];
            require dirname(__DIR__).'/views/prints/preview.php';
        }catch(Throwable $e){
            error_log('FR19 preview: '.$e->getMessage());
            http_response_code(500);exit('Không thể tải dữ liệu phiếu để in.');
        }
    }
    public function request(): void
    {
        $this->allowed();
        header('Content-Type: application/json; charset=utf-8');
        $csrf=(string)($_POST['csrf']??'');
        if($csrf==='' || !isset($_SESSION['csrf_print_voucher']) ||
          !hash_equals($_SESSION['csrf_print_voucher'],$csrf)){
            http_response_code(403);echo json_encode(['ok'=>false,'message'=>'Phiên xác thực in không hợp lệ.']);return;
        }
        $type=trim((string)($_POST['type']??''));$id=trim((string)($_POST['id']??''));
        try{
            $model=new PrintVoucherModel();$v=$model->load($type,$id);
            if(!$v){http_response_code(404);echo json_encode(['ok'=>false,'message'=>'Dữ liệu phiếu không tồn tại']);return;}
            $this->checkScope($v);
            $model->recordRequest((string)Auth::user()['MaTaiKhoan'],$type,$id);
            echo json_encode(['ok'=>true,'message'=>'Đã ghi nhận yêu cầu in.'],JSON_UNESCAPED_UNICODE);
        }catch(Throwable $e){
            error_log('FR19 print: '.$e->getMessage());
            http_response_code(500);echo json_encode(['ok'=>false,'message'=>'Không thể ghi nhận yêu cầu in.'],JSON_UNESCAPED_UNICODE);
        }
    }
}
