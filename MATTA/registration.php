<!DOCTYPE html>
<html lang="en">
<head>
  <title>MATTA</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="jumbotron text-center">
  <h1><b>Management Associate Training & Talent Acquisition <small><b>(MATTA)</b></small></b></h1>
    <p><i><b>Every Dream Deserves A Pathway - Welcome to MATTA!</b></i></p> 
</div>
<nav class="navbar navbar-expand-lg sticky-top" style="background-color: #c7e4f8;">
    <div class="container-fluid">
        <a href="#" class="navbar-brand mb-0 h1"><b>MATTA</b></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse " id="collapsibleNavbar">
            <div class="mx-auto">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <b><a class="nav-link active" href="registration.php">REGISTRATION</a></b>
                    </li>
                    <li class="nav-item">
                        <b><a class="nav-link" href="assessment.html">ASSESSMENT</a></b>
                    </li>
                    <li class="nav-item">
                        <b><a class="nav-link" href="studentPortal.html">STUDENT PORTAL</a></b>
                    </li>    
                </ul>
            </div>
        </div>
    </div>
</nav>
<!-- registration -->
	  
<div class="container">
  <div class="registration-card">
    <h3 class="text-center mb-2"><strong>Registration Form</strong></h3>
    <p class="text-center text-muted mb-4"><span class="asterisk">*</span> Required fields</p>

    <form action=""  method="POST" enctype="multipart/form-data">
      <!-- Personal information -->
      <div class="form-section">
        <h4 class="form-section-title">Personal information</h4>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label for="lastname"><span class="asterisk">*</span> Last name</label>
          <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Enter last name" required autocomplete="family-name">
        </div>
        <div class="form-group col-md-4">
          <label for="firstname"><span class="asterisk">*</span> First name</label>
          <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter first name" required autocomplete="given-name">
        </div>
        <div class="form-group col-md-4">
          <label for="middlename">Middle name</label>
          <input type="text" class="form-control" id="middlename" name="middlename" placeholder="Enter middle name" autocomplete="additional-name">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="email">Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" autocomplete="email">
        </div>
        <div class="form-group col-md-6">
          <label for="contactNumber"><span class="asterisk">*</span> Contact number</label>
          <input type="tel" class="form-control" id="contactNumber" name="contactNumber" placeholder="Enter contact number" required autocomplete="tel">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-7">
          <label for="registerAddress"><span class="asterisk">*</span> Address</label>
          <input type="text" class="form-control" id="registerAddress" name="registerAddress" placeholder="Enter address" required autocomplete="street-address">
        </div>
        <div class="form-group col-md-5">
          <label for="dateOfBirth"><span class="asterisk">*</span> Date of birth</label>
          <input type="date" class="form-control" id="dateOfBirth" name="dateOfBirth" required>
        </div>
      </div>

      <!-- Academic Background -->
      <div class="form-section">
        <h4 class="form-section-title">Academic background</h4>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <label for="schoolUniversity">School / University</label>
          <input type="text" class="form-control" id="schoolUniversity" name="schoolUniversity" placeholder="Enter school or university">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label for="degreeCourse">Degree course</label>
          <input type="text" class="form-control" id="degreeCourse" name="degreeCourse" placeholder="Enter degree course">
        </div>
        <div class="form-group col-md-4">
          <label for="major">Major</label>
          <input type="text" class="form-control" id="major" name="major" placeholder="Enter major">
        </div>
        <div class="form-group col-md-4">
          <label for="yearLevel">Year level</label>
          <input type="text" class="form-control" id="yearLevel" name="yearLevel" placeholder="Enter year level">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <label for="academicAwards">Academic awards / honors</label>
          <input type="text" class="form-control" id="academicAwards" name="academicAwards" placeholder="Awards, student leadership, honors">
        </div>
      </div>

      <!-- Application Track -->
      <div class="form-section">
        <h4 class="form-section-title">Application track</h4>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <label for="applicationTrack">Select your field</label>
          <select class="form-control" id="applicationTrack" name="applicationTrack">
            <option value="" disabled selected>Choose a track...</option>
            <option>Engineering</option>
            <option>Business (Operational / HR / Marketing / Finance)</option>
            <option>Accountancy</option>
            <option>Vocational NCII course</option>
            <option>Technology (IT / Computer Science)</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <!-- Career Pathway -->
      <div class="form-section">
        <h4 class="form-section-title">Career pathway</h4>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <label for="careerPathway">Select your career pathway</label>
          <select class="form-control" id="careerPathway" name="careerPathway">
            <option value="" disabled selected>Choose a pathway...</option>
            <option>Engineering</option>
            <option>Business (Operational / HR / Marketing / Finance)</option>
            <option>Accountancy</option>
            <option>Vocational NCII course</option>
            <option>Technology (IT / Computer Science)</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <!-- Supporting Documents -->
      <div class="form-section">
        <h4 class="form-section-title">Supporting documents</h4>
      </div>

      <div class="form-row">
        <div class="col-12">
          <label class="text-muted mb-2"><em>Upload your resume and other credentials (TOR, certificates, if available).</em></label>
          <input class="form-control" type="file" id="supportingDocuments" name="supportingDocuments">
        </div>
      </div>

      <!-- Work Experience -->
      <div class="form-section">
        <h4 class="form-section-title">Work experience</h4>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <label class="text-muted mb-2"><em>Share your internship, work experience, or relevant skills.</em></label>
          <textarea class="form-control" id="workExperience" name="workExperience" rows="4" placeholder="Do you have any internship or work experience? If yes, please describe.  (Simple right N/A if None)"></textarea>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <textarea class="form-control" id="relevantSkills" name="relevantSkills" rows="4" placeholder="What relevant skills or certifications do you have that support your work experience?  (Simple right N/A if None) "></textarea>
        </div>
      </div>

      <!-- motivation -->
      <div class="form-section">
        <h4 class="form-section-title">Motivation</h4>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <label class="text-muted mb-2"><em>Briefly explain why you want to join BROWAVE MATTA</em></label>
          <textarea class="form-control" id="motivation" name="motivation" rows="4" placeholder="Why do you want to join MATTA PLACEMENT?"></textarea>
        </div>
      </div>

      <!-- declaration -->
      <div class="form-row">
        <div class="form-group col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="correctInformation" name="correctInformation" required>
            <label class="form-check-label" for="correctInformation">
              I hereby declare that all the information provided is true and correct to the best of my knowledge.
            </label>
          </div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
            <label class="form-check-label" for="consent">
              I consent to the use of my information for recruitment purposes by Browave.
            </label>
          </div>
        </div>
      </div>

      <!-- submit -->
      <div class="text-right mt-4">
        <button type="submit" name="submit" value="submit" class="btn btn-primary btn-lg btn-block px-5">Submit</button>
      </div>
    </form>
  </div>
</div>

<footer class="text-center py-4">
  <p class="mb-0">copyright @ MATTA 2026 Browave Corporation All Rights Reserved.</p>
</footer>

<?php
if (isset($_POST['submit'])) {
    require_once 'includes/connection.php';
    $conn = connectionDatabase();

    // Sanitize inputs and ensure required fields are present
    $lastname = mysqli_real_escape_string($conn, trim($_POST['lastname'] ?? ''));
    $firstname = mysqli_real_escape_string($conn, trim($_POST['firstname'] ?? ''));
    $middlename = mysqli_real_escape_string($conn, trim($_POST['middlename'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $contactNumber = mysqli_real_escape_string($conn, trim($_POST['contactNumber'] ?? ''));
    $registerAddress = mysqli_real_escape_string($conn, trim($_POST['registerAddress'] ?? ''));
    $dateOfBirth = mysqli_real_escape_string($conn, trim($_POST['dateOfBirth'] ?? ''));
    $schoolUniversity = mysqli_real_escape_string($conn, trim($_POST['schoolUniversity'] ?? ''));
    $degreeCourse = mysqli_real_escape_string($conn, trim($_POST['degreeCourse'] ?? ''));
    $major = mysqli_real_escape_string($conn, trim($_POST['major'] ?? ''));
    $yearLevel = mysqli_real_escape_string($conn, trim($_POST['yearLevel'] ?? ''));
    $academicAwards = mysqli_real_escape_string($conn, trim($_POST['academicAwards'] ?? ''));
    $applicationTrack = mysqli_real_escape_string($conn, trim($_POST['applicationTrack'] ?? ''));
    $careerPathway = mysqli_real_escape_string($conn, trim($_POST['careerPathway'] ?? ''));
    $workExperience = mysqli_real_escape_string($conn, trim($_POST['workExperience'] ?? ''));
    $relevantSkills = mysqli_real_escape_string($conn, trim($_POST['relevantSkills'] ?? ''));
    $motivation = mysqli_real_escape_string($conn, trim($_POST['motivation'] ?? ''));
    $correctInformation = isset($_POST['correctInformation']) ? 1 : 0;
    $consent = isset($_POST['consent']) ? 1 : 0;

    // Handle file upload
    $supportingDocuments = '';
    if (!empty($_FILES['supportingDocuments']['name'])) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = basename($_FILES['supportingDocuments']['name']);
        $targetPath = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['supportingDocuments']['tmp_name'], $targetPath)) {
            $supportingDocuments = $filename;
        }
    }

    // Use a prepared statement to avoid SQL injection and ensure correct column mapping
    $sql = "INSERT INTO registration (
                first_name, middle_name, last_name, email, contact_number,
                date_of_birth, register_address, school_university,
                degree_course, major, year_level,
                academic_awards, application_track, career_pathway,
                supporting_documents, work_experience, relevant_skills,
                motivation, correct_information, consent
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            'ssssssssssssssssssii',
            $firstname,
            $middlename,
            $lastname,
            $email,
            $contactNumber,
            $dateOfBirth,
            $registerAddress,
            $schoolUniversity,
            $degreeCourse,
            $major,
            $yearLevel,
            $academicAwards,
            $applicationTrack,
            $careerPathway,
            $supportingDocuments,
            $workExperience,
            $relevantSkills,
            $motivation,
            $correctInformation,
            $consent
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Registration submitted successfully',
                            confirmButtonText: 'OK'
                        });
                    </script>";
        } else {
            echo "<script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Insert failed',
                            text: '" . mysqli_stmt_error($stmt) . "',
                            confirmButtonText: 'OK'
                        });
                    </script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Database error',
                        text: '" . mysqli_error($conn) . "',
                        confirmButtonText: 'OK'
                    });
                </script>";
    }

    mysqli_close($conn);
}
?>

</body>
</html>