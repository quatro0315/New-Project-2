<style>

    .logout-btn {
        background-color: #f44336;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        button-align: center;
        margin-left: 730px;
        margin-top: 20px;
    }
    .logout-btn:hover {
        background-color: #da190b;
    }
    .logout-btn:active {
        background-color: #da190b;
        box-shadow: 0 5px #666;
        transform: translateY(4px);
    }

    h2{
        text-align: center;
        padding-top: 20px;  
        margin-top: 100px;
    }



</style>

<form action="index.html" method="get">
    <input type="hidden" name="email" value="<?php echo $_POST['email']; ?>">
 
    
<?php
    $fullName = $_POST['fullName'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];
    $fullAddress = $_POST['fullAddress'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $postalCode = $_POST['postalCode'];
    $civilStatus = $_POST['civilStatus'];
    $contactNumber = $_POST['contactNumber'];
    $educationalAttainment = $_POST['educationalAttainment'];
    $course = $_POST['course'];
    $yearLevel = $_POST['yearLevel'];
    $school = $_POST['school'];
    $preferredProgramming = $_POST['preferredProgramming'];
    $hobbies = $_POST['hobbies'];
    $introduction = $_POST['introduction'];
    echo "<h2> Welcome, $fullName! </h2>";
    echo "<table align='center'border='1'>
            <tr><td>Email:</td><td>$email
            <tr><td>Username:</td><td>$username
            <tr><td>Age:</td><td>$age
            <tr><td>Gender:</td><td>$gender
            <tr><td>Birthday:</td><td>$birthday
            <tr><td>Contact Number:</td><td>$contactNumber
            <tr><td>Full Address:</td><td>$fullAddress
            <tr><td>City:</td><td>$city
            <tr><td>Province:</td><td>$province
            <tr><td>Postal Code:</td><td>$postalCode
            <tr><td>Civil Status:</td><td>$civilStatus
            <tr><td>Educational Attainment:</td><td>$educationalAttainment
            <tr><td>Year Level:</td><td>$yearLevel
            <tr><td>Course/Program:</td><td>$course
            <tr><td>School/University:</td><td>$school
            <tr><td>Preferred Programming Language:</td><td>$preferredProgramming
            <tr><td>Hobbies:</td><td>" . implode(", ", $hobbies) . "
            <tr><td>Short Personal Introduction:</td><td>$introduction
        </table>";

    echo "<input class='logout-btn' type='submit' value='Logout'>";
?>
