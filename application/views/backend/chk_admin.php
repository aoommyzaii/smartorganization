  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>ลงทะเบียน</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-default">          
          <!-- /.card-header -->
           <form action="<?= site_url('Admin/chk_admin'); ?>" method="post" enctype="multipart/form-data">
          <div class="card-body">
            <h3><b><span class="badge bg-success">- ยืนยัน Admin -</span></b></h3>
            <div class="row">
            <input type="text"  name="admin_status" class="form-control" hidden value="1">
              <div class="card-footer">
                  <input type="submit" class="btn btn-primary" value="ยืนยัน" >
            </div>
              </form>
            <!-- /.row -->
          </div>
          <!-- /.card-body -->
        </div>
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>