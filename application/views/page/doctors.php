<?php
  $departments = get_department();
?>

<div class="page-title">
  <div class="title_left">
    <?php echo form_open('', array("method" => "get")); ?>
      <div class="form-group">
        <label class="control-label col-md-4 col-sm-4 col-xs-12" style="line-height:38px;">
          Select Department
        </label>
        <div class="col-md-8 col-sm-8 col-xs-12">
          <select class="form-control" name="department" onchange="this.form.submit();">
            <option value="">All</option>
            <?php
              if (!empty($departments)) {
                foreach ($departments as $department) {
                  $selected = (isset($_GET['department']) && $_GET['department'] == $department->id) ? 'selected' : '';
                  echo '<option value="'.$department->id.'" '.$selected.'>'.$department->name.'</option>';
                }
              }
            ?>
          </select>
        </div>
      </div>
    <?php echo form_close(); ?>
  </div>

  <div class="title_right">
    <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
      <?php
        echo form_open('', array("method" => "get"));
        if (isset($_GET['department'])) {
          echo '<input type="hidden" name="department" value="'.$_GET['department'].'">';
        }
      ?>
        <div class="input-group">
          <input type="text" class="form-control" name="s" placeholder="Search Doctors">
          <span class="input-group-btn">
            <button class="btn btn-default" type="submit">Search</button>
          </span>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<div class="row">
<?php
  $bgClass = array("bg-red", "bg-default", "bg-green");

  if (empty($doctors)):
?>
  <div class="alert alert-danger alert-dismissible fade in" role="alert">
    <button type="button" class="close" data-dismiss="alert">
      <span aria-hidden="true">×</span>
    </button>
    <strong>No Doctors Found!</strong>
  </div>
<?php
  else:
    foreach ($doctors as $doctor):

      /**
       * ============================
       * 🔥 BULLETPROOF IMAGE HANDLING
       * ============================
       * DB may contain:
       *  - http://localhost/.../doctor-1.jpg
       *  - uploads/doctor-1.jpg
       *  - doctor-1.jpg
       * We ONLY want: doctor-1.jpg
       */

      if (!empty($doctor->picture)) {
        $filename = basename($doctor->picture); // doctor-1.jpg
        $image = base_url('uploads/' . $filename);
      } else {
        $image = base_url('uploads/default-doctor.jpg');
      }
?>
  <div class="col-md-3 col-xs-12 widget widget_tally_box doctor_profile_widget">
    <div class="x_panel fixed_height_390 <?php echo $bgClass[array_rand($bgClass)]; ?>">
      <div class="x_content">

        <!-- ✅ IMAGE (WORKS ON LOCAL + LIVE) -->
        <div class="pro_img"
             style="background-image:url('<?php echo $image; ?>');">
        </div>

        <h3 class="name"><?php echo $doctor->name; ?></h3>

        <ul class="list-inline widget_tally">
          <li>
            <p>
              <strong>D.N:</strong>
              <?php
                $dept = get_department(array("id" => $doctor->department));
                echo !empty($dept) ? $dept[0]->name : 'N/A';
              ?>
            </p>
          </li>

          <li>
            <p><strong>Country:</strong> <?php echo get_country($doctor->country); ?></p>
          </li>

          <li>
            <p><strong>Email:</strong> <?php echo $doctor->email; ?></p>
          </li>
        </ul>

        <div class="bottom text-center">
          <a href="<?php echo base_url('page/TakeAppoinment/'.$doctor->id); ?>"
             class="btn btn-success">
            Take Appointment Now
          </a>
        </div>

      </div>
    </div>
  </div>
<?php
    endforeach;
  endif;
?>
</div>
