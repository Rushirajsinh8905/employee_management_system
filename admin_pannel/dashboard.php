<?php include('includes/header.php'); ?>
<?php include('includes/sitebar.php'); ?>
<?php include('includes/admin_navbar.php'); ?>
<?php include('dbconnection.php'); ?>

<?php

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM employeedetails");
$total_employees = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM admindetails");
$total_admins = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM interdetails");
$total_inters = mysqli_fetch_assoc($result)['total'];

$total_persons = $total_admins + $total_employees + $total_inters;

$result = mysqli_query($conn, "select count(*) as active from admindetails left join commondetails on admindetails.common_id=commondetails.common_id where working_status='active'");
$total_active_admins = mysqli_fetch_assoc($result)["active"];

$result = mysqli_query($conn, "select count(*) as active from employeedetails left join commondetails on employeedetails.common_id=commondetails.common_id where working_status='active'");
$total_active_employees = mysqli_fetch_assoc($result)["active"];

$result = mysqli_query($conn, "select count(*) as active from interdetails left join commondetails on interdetails.common_id=commondetails.common_id where working_status='active'");
$total_active_interns = mysqli_fetch_assoc($result)["active"];

$total_active_persons = $total_active_admins + $total_active_employees + $total_active_interns;

// Initialize arrays to store data
$years = array();
$employeesData = array();
$internsData = array();

// Query to fetch employee data year-wise
$sqlEmployees = "SELECT YEAR(date_of_joining) AS year, COUNT(*) AS count
                 FROM employeedetails
                 GROUP BY YEAR(date_of_joining)
                 ORDER BY YEAR(date_of_joining)";

$resultEmployees = $conn->query($sqlEmployees);

while ($row = $resultEmployees->fetch_assoc()) {
  $years[] = $row['year'];
  $employeesData[] = $row['count'];
}

// Query to fetch intern data year-wise
$sqlInterns = "SELECT YEAR(date_of_joining) AS year, COUNT(*) AS count
               FROM interdetails
               GROUP BY YEAR(date_of_joining)
               ORDER BY YEAR(date_of_joining)";

$resultInterns = $conn->query($sqlInterns);

while ($row = $resultInterns->fetch_assoc()) {
  // Ensure years array includes all years from both datasets
  if (!in_array($row['year'], $years)) {
    $years[] = $row['year'];
  }
  // Store interns data in corresponding year index
  $internsData[array_search($row['year'], $years)] = $row['count'];
}

// Fill missing years in internsData with 0
$internsData = array_replace(array_fill(0, count($years), 0), $internsData);

// Close connection
$conn->close();
?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
            <li class="breadcrumb-item active">Dashboard </li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>

  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?php echo $total_persons; ?></h3>
              <p>Total Persons</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="#" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?php echo $total_admins; ?></h3>
              <p>Total Connected Admins</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="details_admin.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?php echo $total_employees; ?></h3>
              <p>Total Connected Employees</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="details_employee.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?php echo $total_inters; ?></h3>
              <p>Total Connected Interns</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="details_intern.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div><!-- /.container-fluid -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?php echo $total_active_persons; ?></h3>
              <p>Total Working Persons</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="#" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?php echo $total_active_admins; ?></h3>
              <p>Total Working Admins</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="details_admin.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?php echo $total_active_employees; ?></h3>
              <p>Total Working Employees</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="details_employee.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?php echo $total_active_interns; ?></h3>
              <p>Total Working Interns</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="details_intern.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!DOCTYPE html>
      <html>

      <head>
        <title>Year-wise Data Chart</title>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
      </head>

      <body>
        <canvas id="myChart" style="width:100%;max-width:800px;height:400px;"></canvas>

        <script>
          // Convert PHP arrays to JavaScript arrays
          const years = <?php echo json_encode($years); ?>;
          const employeesData = <?php echo json_encode($employeesData); ?>;
          const internsData = <?php echo json_encode($internsData); ?>;

          // Chart.js setup
          new Chart(document.getElementById('myChart'), {
            type: 'line',
            data: {
              labels: years,
              datasets: [{
                  label: 'Employees',
                  data: employeesData,
                  borderColor: 'red',
                  fill: false
                },
                {
                  label: 'Interns',
                  data: internsData,
                  borderColor: 'green',
                  fill: false
                }
              ]
            },
            options: {
              scales: {
                yAxes: [{
                  ticks: {
                    beginAtZero: true
                  }
                }]
              },
              title: {
                display: true,
                text: 'Year-wise Data'
              },
              legend: {
                display: true,
                position: 'top'
              }
            }
          });
        </script>
      </body>

      </html>


    </div>
  </section>
</div>
<?php include('includes/footer.php'); ?>