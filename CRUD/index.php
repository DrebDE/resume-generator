<?php
    require 'config.php';

    $users = [];
    $where = "";
    $nagan = mysqli_real_escape_string($mysqli, $_GET['nagan'] ?? '');
    $gender = $_GET['gender'] ?? '';
    $date = $_GET['date'] ?? '';

    if($nagan != ''){
        $where .= " AND (Users.Lastname LIKE '%$nagan%' OR Users.Firstname LIKE '%$nagan%'
            OR Users.Middlename LIKE '%$nagan%' OR Users.user_ID IN
            (SELECT User_Course.user_ID FROM User_Course JOIN Course ON Course.Course_ID = User_Course.course_ID
            WHERE Course.description LIKE '%$nagan%' OR Course.course_code LIKE '%$nagan%'))";
    }
    if(in_array($gender, ['M', 'F'], true)){
        $where .= " AND Users.Gender = '$gender'";
    }
    if($date != '' && preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $date)){
        $date = mysqli_real_escape_string($mysqli, $date);
        $where .= " AND DATE(Users.Date_Created) = '$date'";
    }

    $sql = "SELECT
                    Users.user_ID,
                    Users.Firstname,
                    Users.Middlename,
                    Users.Lastname,
                    Users.Birthdate,
                    Users.Gender,
                    Users.Email,
                    Users.Date_Created,
                    Course.Course_ID,
                    Course.name,
                    Course.description,
                    Course.course_code,
                    Course.status,
                    Course.date_created

                FROM Users

                LEFT JOIN User_Course
                    ON Users.user_ID = User_Course.user_ID

                LEFT JOIN Course
                    ON User_Course.course_ID = Course.Course_ID
                WHERE 1=1 $where ORDER BY Users.user_ID DESC;";

    if($result = mysqli_query($mysqli, $sql)) {
        while ($row = mysqli_fetch_assoc($result)){
            $id = $row['user_ID'];
            if (!isset($users[$id])) {
                $users[$id] = $row;
                $users[$id]['courses'] = [];
            }
            if ($row['Course_ID'] !== null) {
                $users[$id]['courses'][] = $row;
            }
        }
        $users = array_values($users);
    } else {
        die('Query error: '.mysqli_error($mysqli));
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student &amp; Course List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">
		<div class="container py-5">
			<div class="d-flex justify-content-between align-items-center bg-dark text-white rounded p-3 mb-3">
				<h1 class="h3">Student &amp; Course Management System</h1>
				<a href="add.php" class="btn btn-success">+ Add New User</a>
			</div>

			<form method="get" class="card card-body shadow-sm mb-3">
				<div class="row g-2 align-items-end">
					<div class="col-md-4"><label class="form-label">Keyword</label><input class="form-control" type="text" name="nagan" value="<?= htmlspecialchars($nagan, ENT_QUOTES) ?>" placeholder="Search name, description, course code..."></div>
					<div class="col-md-3"><label class="form-label">Gender</label><select class="form-select" name="gender"><option value="">All Gender</option><option value="F" <?= $gender === 'F' ? 'selected' : '' ?>>Female</option><option value="M" <?= $gender === 'M' ? 'selected' : '' ?>>Male</option></select></div>
					<div class="col-md-3"><label class="form-label">User Date Created</label><input class="form-control" type="date" name="date" value="<?= htmlspecialchars($date, ENT_QUOTES) ?>"></div>
					<div class="col-md-2 d-grid gap-2"><button class="btn btn-primary">Search</button><a href="index.php" class="btn btn-secondary">Reset</a></div>
				</div>
			</form>

			<?php if(count($users) === 0): ?>
				<div class="alert alert-info">No records found. Click <b>+ Add New User</b> to create one.</div>
			<?php else: ?>
                <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle mb-0">
					<thead>
						<tr>
						<th>User ID</th>
						<th>Last Name</th>
						<th>First Name</th>
						<th>Middle Name</th>
						<th>Birthdate</th>
						<th>Gender</th>
						<th>Email</th>
                        <th>Date Created</th>
                        <th>Course ID</th>
                        <th>Course Name</th>
                        <th>Description</th>
                        <th>Course Code</th>
                        <th>status(on/off)</th>
                        <th>Course Date Created</th>
                        <th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($users as $c): ?>
						<tr>
							<td><?php echo htmlspecialchars($c['user_ID']); ?></td>
							<td><?php echo htmlspecialchars($c['Lastname']); ?></td>
							<td><?php echo htmlspecialchars($c['Firstname']); ?></td>
							<td><?php echo htmlspecialchars($c['Middlename']); ?></td>
							<td><?php echo htmlspecialchars($c['Birthdate']); ?></td>
                            <td><?php
								if ($c['Gender']=="F") { echo "FEMALE";}else{echo "MALE";} ?></td>
                            <td><?php echo htmlspecialchars($c['Email']); ?></td>
                            <td><?php echo htmlspecialchars($c['Date_Created']); ?></td>
							<td><?php foreach($c['courses'] as $course) echo htmlspecialchars($course['Course_ID']) . '<br>'; ?></td>
							<td><?php foreach($c['courses'] as $course) echo htmlspecialchars($course['name']) . '<br>'; ?></td>
							<td><?php foreach($c['courses'] as $course) echo htmlspecialchars($course['description']) . '<br>'; ?></td>
							<td><?php foreach($c['courses'] as $course) echo htmlspecialchars($course['course_code']) . '<br>'; ?></td>
							<td><?php foreach($c['courses'] as $course) echo htmlspecialchars($course['status']) . '<br>'; ?></td>
                            <td><?php foreach($c['courses'] as $course) echo htmlspecialchars($course['date_created']) . '<br>'; ?></td>
							<td>
							<a href="edit.php?id=<?php echo $c['user_ID']; ?>" class="btn btn-sm btn-warning">Edit</a>
							<a href="delete.php?id=<?php echo $c['user_ID']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this contact?');">Delete</a>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
                </div>
			<?php endif; ?>
		</div>
	</body>
</html>
