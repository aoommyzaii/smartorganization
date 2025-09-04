
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="a">หน้าหลัก</h1>

        </div>
        <!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a>หน้าหลัก</a></li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="card">
              <div class="card-body pad table-responsive">
                <div class="card-footer">
                <div class="row">
                  
                  <div class="col-sm-6 col-12" >
                  <a class="description-block bg-light shadow" href="<?= site_url('inventory/data_list/'.$type='T1'); ?>">
                      <br>
                      <span class="description-percentage text-primary"><i class="fas fa-faucet" style="font-size:48px;"></i></span>
                      <h5 class="description-header"><br></h5>
                      <span class="description-text" style="color: #000000;"><br>ครุภัณฑ์<br>ต่ำกว่า 10,000-</span>
                    </a>
                  </div>
                  <!-- /.col -->
                  
                  <div class="col-sm-6 col-12" >
                  <a class="description-block bg-light shadow" href="<?= site_url('inventory/data_list/'.$type='T2'); ?>">
                      <br>
                      <span class="description-percentage text-success"><i class="fas fa-fan" style="font-size: 48px;"></i></span>
                      <h5 class="description-header"><br></h5>
                      <span class="description-text" style="color: #000000;"><br>ครุภัณฑ์<br>เกิน 10,000-</span>
                    </a>
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
              </div>
              <!-- /.card -->
            </div>
        
      </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->