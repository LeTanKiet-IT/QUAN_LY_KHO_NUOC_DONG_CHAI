<?php
/** FR14 - actor Bộ phận Quản lý kho. */
final class DispatchController extends BaseController
{
    public function index(): void
    {
        Auth::allow('KHO_DIEUPHOI');
        if (empty($_SESSION['csrf_dispatch'])) $_SESSION['csrf_dispatch']=bin2hex(random_bytes(32));
        $kind = (string)($_GET['kind'] ?? '');
        if (!in_array($kind,['','NHAP','XUAT'],true)) $kind='';
        $selectedKind=trim((string)($_GET['type']??''));
        $selectedId=trim((string)($_GET['id']??''));
        $model=new DispatchModel();
        $requests=[];$warehouses=[];$employees=[];$candidates=[];$products=[];$error='';$selected=null;
        try {
            $requests=$model->requests($kind);
            $warehouses=$model->warehouses();
            $employees=$model->employees();
            $candidates=$model->importCandidates();$products=$model->products();
            foreach($requests as $row) {
                if ($row['Loai']===$selectedKind && $row['MaYeuCau']===$selectedId) {$selected=$row;break;}
            }
        } catch(Throwable $e) {
            error_log('FR14 index: '.$e->getMessage());
            $error='Không thể tải yêu cầu điều phối. Hãy kiểm tra đã import SQL FR14/15/19 và UC Quản lý kho.';
        }
        $title='Điều phối lệnh nhập / xuất kho';
        $csrf=$_SESSION['csrf_dispatch'];
        $this->render('dispatch/index',compact('title','kind','selectedKind','selectedId','requests','warehouses','employees','error','selected','csrf','candidates','products'));
    }

    public function create(): void
    {
        Auth::allow('KHO_DIEUPHOI');
        if (empty($_SESSION['csrf_dispatch'])||!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf_dispatch']??'',$_POST['csrf'])) {http_response_code(403);exit('Phiên không hợp lệ.');}
        try{
            $id=(new DispatchModel())->createRequest(trim((string)($_POST['kind']??'')),trim((string)($_POST['candidate']??'')),trim((string)($_POST['item']??'')),trim((string)($_POST['quantity']??'')),trim((string)($_POST['recipient']??'')),trim((string)($_POST['reference']??'')),(string)Auth::user()['MaTaiKhoan']);
            $_SESSION['csrf_dispatch']=bin2hex(random_bytes(32));
            $this->msg('success','Đã tiếp nhận yêu cầu '.$id.'; chưa thay đổi tồn kho.');
        }catch(Throwable $e){error_log('FR14 create: '.$e->getMessage());$this->msg('error',$e instanceof RuntimeException||$e instanceof InvalidArgumentException?$e->getMessage():'Không thể tiếp nhận yêu cầu.');}
        $this->go('/dispatch');
    }

    public function save(): void
    {
        Auth::allow('KHO_DIEUPHOI');
        if (!isset($_SESSION['csrf_dispatch']) || !is_string($_POST['csrf']??null)
            || !hash_equals($_SESSION['csrf_dispatch'],$_POST['csrf'])) {
            http_response_code(403);exit('Phiên làm việc không hợp lệ, vui lòng tải lại trang.');
        }
        $kind=trim((string)($_POST['kind']??''));
        $id=trim((string)($_POST['request_id']??''));
        $warehouse=trim((string)($_POST['warehouse']??''));
        $employee=trim((string)($_POST['employee']??''));
        $back='/dispatch'.($id!=='' && in_array($kind,['NHAP','XUAT'],true)?'?'.http_build_query(['type'=>$kind,'id'=>$id]):'');
        try {
            $user=Auth::user();
            $message=(new DispatchModel())->dispatch($kind,$id,$warehouse,$employee,(string)$user['MaTaiKhoan']);
            $_SESSION['csrf_dispatch']=bin2hex(random_bytes(32));
            $this->msg('success',$message);
            $this->go($back);
        } catch (InvalidArgumentException|RuntimeException $e) {
            $this->msg('error',$e->getMessage());
        } catch (Throwable $e) {
            error_log('FR14 save: '.$e->getMessage());
            $this->msg('error','Không thể lưu điều phối. Dữ liệu chưa thay đổi.');
        }
        $this->go($back);
    }
}
