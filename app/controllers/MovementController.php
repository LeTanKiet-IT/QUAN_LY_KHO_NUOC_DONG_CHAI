<?php
/** FR15 - actor Bộ phận Quản lý kho. */
final class MovementController extends BaseController
{
    public function index(): void
    {
        Auth::allow('NHAPXUATTON_XEM');
        $f=[
            'warehouse'=>trim((string)($_GET['warehouse']??'')),
            'type'=>trim((string)($_GET['type']??'')),
            'kind'=>trim((string)($_GET['kind']??'')),
            'from'=>trim((string)($_GET['from']??date('Y-m-d',strtotime('-180 days')))),
            'to'=>trim((string)($_GET['to']??date('Y-m-d')))
        ];
        $error='';$entries=[];$stocks=[];$warehouses=[];
        if(!in_array($f['type'],['','NGUYEN_LIEU','THANH_PHAM'],true) ||
           !in_array($f['kind'],['','NHAP','XUAT'],true)){
            $error='Loại hàng hoặc loại giao dịch không hợp lệ.';
        }
        foreach(['from','to'] as $field){
            $d=DateTimeImmutable::createFromFormat('!Y-m-d',$f[$field]);
            if(!$d || $d->format('Y-m-d')!==$f[$field])$error='Khoảng thời gian không hợp lệ.';
        }
        if(!$error && ($f['from']>$f['to'] || (strtotime($f['to'])-strtotime($f['from']))>366*86400)){
            $error='Ngày bắt đầu phải trước ngày kết thúc; khoảng lọc tối đa 366 ngày.';
        }
        try{
            $model=new MovementModel();
            $warehouses=$model->warehouses();
            if($f['warehouse']!=='' && !in_array($f['warehouse'],array_column($warehouses,'MaKho'),true)){
                $error='Kho được chọn không hợp lệ.';
            }
            if($error===''){$entries=$model->entries($f);$stocks=$model->stocks($f);}
        } catch(Throwable $e){
            error_log('FR15: '.$e->getMessage());
            $error='Không thể tải dữ liệu lúc này, vui lòng thử lại sau';
        }
        $title='Theo dõi Nhập - Xuất - Tồn';
        $this->render('movements/index',compact('title','f','error','entries','stocks','warehouses'));
    }
}
