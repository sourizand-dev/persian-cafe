<?php

$db = mysqli_connect('localhost','damaacaf_hosein27','hosein5627');


if(isset($_GET['del'])){
  $del_id = $_GET['del'];
  $sql = mysqli_query($db,"UPDATE `menu` SET `del`='1' WHERE id='$del_id'");
}

if(isset($_GET['Itemname'])){

  $itemname = $_GET['Itemname'];
  $itemrate = $_GET['Itemrate'];

  $sql = mysqli_query($db,"INSERT INTO `menu`( `name`, `rate` ) VALUES ('$itemname','$itemrate')");
}

?>

<html lang="fa" dir="rtl">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta charset="UTF-8">
    <title>ادمین پیج داما</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script src="path/to/local/jquery.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
  </head>

<body style="direction: rtl; font-family: dama;">

<!-- Modal add-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">ثبت آیتم جدید</h1>
      </div>

      <form action="datatables.php" method="get">
      <div class="modal-body">
        
      <label for="Itemname" class="form-label">نام آیتم</label>
      <input type="text" class="form-control" id="Itemname" name="Itemname">
      <br>
      
      <label for="Itemrate" class="form-label">قیمت</label>
      <input type="text" class="form-control" id="Itemrate" name="Itemrate">
      <br>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
        <button type="submit" class="btn btn-primary">ثبت آیتم</button>
      </div>

    </form>

    </div>
  </div>
</div>

<!-- Modal edit-->
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">ویرایش آیتم</h5>
        
      </div>
      <div class="modal-body">
        <form id="edit-form">
          <input type="hidden" id="edit-id" name="id" /> 
          <div class="mb-3">
            <label for="edit-name" class="form-label">نام آیتم</label>
            <input type="text" class="form-control" id="edit-name" name="name">
          </div>
          <div class="mb-3">
            <label for="edit-rate" class="form-label">قیمت</label>
            <input type="text" class="form-control" id="edit-rate" name="rate">
          </div>
          <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
        </form>
      </div>
    </div>
  </div>
</div>


    <div class="wrapper">
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <div class="logo-header" data-background-color="dark">            
              <img src="assets/img/gavazn.png" alt="navbar brand" class="navbar-brand" height="100"/>
            </a>      
          </div>    
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner" style="direction: rtl;">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">      
                  <p>داشبورد</p>            
            </ul>
          </div>
        </div>       
      </div>
      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">     
            <div class="logo-header" data-background-color="dark">                           
              </a>
              <div class="nav-toggle">         
              </div>       
            </div>     
          </div>   
          <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
            <div class="container-fluid">
              <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">               
              </nav>
              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">                                    
                    <div class="avatar-sm">
                      <img src="assets/img/DAMA.png" class="avatar-img rounded-circle"/>
                    </div>
                    <span class="profile-username">
                      <span class="op-7">سلام</span>
                      <span class="fw-bold">ادمین</span>
                    </span>                 
            </div>
          </nav>         
            </div>
              <div class="col-md-12">
                <div class="card">                
                  <div class="card-body">                  
                    <div
                      class="modal fade"
                      id="addRowModal"
                      tabindex="-1"
                      role="dialog"
                      aria-hidden="true"
                    >
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          
                        </div>
                      </div>
                    </div>
                    <div>
                      <table
                        id="add-row"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>شماره</th>
                            <th>نام محصول</th>
                            <th>قیمت</th>
                            <th style="width: 30%">ویرایش</th>
                          </tr>
                        </thead>
                        <tfoot>
                          
                          <tr>
                            <th>شماره</th>
                            <th>نام محصول</th>
                            <th>قیمت</th>
                            <th>ویرایش</th>
                          </tr>
                        </tfoot>
                        <tbody>
                        <?php
                     $sql = mysqli_query($db,"SELECT * FROM `menu` WHERE del='0'");
                 
                     while ($row = mysqli_fetch_assoc($sql)){

                      $id = $row['id'];
                      $name = $row['name'];
                      $rate = $row['rate'];                     

                      echo "
                          <tr>
                            <td>$id</td>
                            <td>$name</td>
                            <td>$rate</td>
                            <td>

                              <button class='btn btn-link' data-bs-toggle='modal' data-bs-target='#exampleModal'>
                                <i class='fa fa-folder'></i>
                              </button>

                                <button class='btn btn-link' data-bs-toggle='modal' data-bs-target='#exampleModal1' data-id='$id' data-name='$name' data-rate='$rate'>
                                  <i class='fa fa-edit'></i>
                                </button>

                              <a href='datatables.php?del=$id'>
                                <button class='btn btn-link'>
                                  <i class='fa fa-times'></i>
                                </button>
                              </a>

                            </td>
                          </tr>
                         ";
                        }
                       
                        ?>                      
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
            </nav>
            <div class="copyright">
              Designer<i class="fa fa-heart heart text-danger"></i> by
              <a href="http://www.sourizand.com">souri.zand</a>        
            </div>
          </div>
        </footer> 

      </div>   
      </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script type="text/javascript" charset="utf8" src="path/to/local/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script> 
    <script>
  $('#exampleModal1').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // دکمه ویرایش که روی آن کلیک شده
    var itemId = button.data('id');      // شناسه آیتم
    var itemName = button.data('name');  // نام آیتم
    var itemRate = button.data('rate');  // قیمت آیتم

    // قرار دادن مقادیر در فیلدهای فرم مدال
    var modal = $(this);
    modal.find('#edit-id').val(itemId);
    modal.find('#edit-name').val(itemName);
    modal.find('#edit-rate').val(itemRate);
  });

  $('#edit-form').on('submit', function(e) {
    e.preventDefault(); // جلوگیری از ارسال فرم به صورت عادی

    var formData = {
        id: $('#edit-id').val(),
        name: $('#edit-name').val(),
        rate: $('#edit-rate').val()
    };

    // بررسی مقدار فرم داده‌ها
    console.log(formData);

    $.ajax({
      url: 'update_item.php', // آدرس فایل PHP
      type: 'POST',
      data: formData, // داده‌ها
      success: function(response) {
          console.log(response); // نمایش پاسخ در کنسول

          // بررسی موفقیت عملیات
          var responseData = JSON.parse(response);
          if (responseData.success) {
              $('#exampleModal1').modal('hide'); // بستن مدال
               // نمایش پیام موفقیت
              location.reload(); // بارگذاری مجدد صفحه
          } else {
              alert(responseData.message); // نمایش پیام خطا
          }
      },
      error: function(xhr, status, error) {
         
      }
    });
  });
</script>

    <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

        $("#multi-filter-select").DataTable({
          pageLength: 5,
          initComplete: function () {
            this.api()
              .columns()
              .every(function () {
                var column = this;
                var select = $(
                  '<select class="form-select"><option value=""></option></select>'
                )
                  .appendTo($(column.footer()).empty())
                  .on("change", function () {
                    var val = $.fn.dataTable.util.escapeRegex($(this).val());

                    column
                      .search(val ? "^" + val + "$" : "", true, false)
                      .draw();
                  });

                column
                  .data()
                  .unique()
                  .sort()
                  .each(function (d, j) {
                    select.append(
                      '<option value="' + d + '">' + d + "</option>"
                    );
                  });
              });
          },
        });

        // Add Row
        $("#add-row").DataTable({
          pageLength: 5,
        });

        var action =
          '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

        $("#addRowButton").click(function () {
          $("#add-row")
            .dataTable()
            .fnAddData([
              $("#addName").val(),
              $("#addPosition").val(),
              $("#addOffice").val(),
              action,
            ]);
          $("#addRowModal").modal("hide");
        });
      });
    </script>
  </body>
</html>