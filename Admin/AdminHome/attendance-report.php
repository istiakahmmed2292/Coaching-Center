<?php include 'header-link.php' ?>
<?php include 'nav-bar.php' ?>
<?php include 'header-top-chat.php' ?>

<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                <h5 class="m-b-10 text-light">Attendance Reports</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Filter Reports</h5>
                                    </div>
                                    <div class="card-body">
                                        <form method="get" action="attendance-report-view">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Select Class</label>
                                                        <select name="class_id" class="form-control" required>
                                                            <option value="">-- Select Class --</option>
                                                            <?php
                                                            $sql = "SELECT * FROM class_section ORDER BY class_name";
                                                            $result = $con->query($sql);
                                                            while($row = $result->fetch_assoc()) {
                                                                echo "<option value='{$row['class_id']}'>{$row['class_name']}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>From Date</label>
                                                        <input type="date" name="from_date" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>To Date</label>
                                                        <input type="date" name="to_date" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>&nbsp;</label>
                                                        <button type="submit" class="btn btn-primary btn-block">Generate</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php' ?>