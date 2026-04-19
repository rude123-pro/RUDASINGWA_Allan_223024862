<?php 
include('db.php'); 

if(isset($_POST['submit'])) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $dob = $_POST['year'] . "-" . $_POST['month'] . "-" . $_POST['day'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $address = $_POST['address'];
    $city = $_POST['city'];
    $pin = $_POST['pin'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    
 
    $hobbies_array = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];
    if(!empty($_POST['other_hobby'])) {
        $hobbies_array[] = $_POST['other_hobby'];
    }
    $hobbies_string = implode(", ", $hobbies_array);

    $sql = "INSERT INTO students (first_name, last_name, dob, email, mobile, gender, address, city, pin_code, state, country, hobbies) 
            VALUES ('$fname', '$lname', '$dob', '$email', '$mobile', '$gender', '$address', '$city', '$pin', '$state', '$country', '$hobbies_string')";
    
    if($conn->query($sql)) {
        echo "<script>alert('Student Registered Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: 'Times New Roman', serif; padding: 20px; }
        .form-container { width: 700px; margin: auto; padding: 20px; }
        h2 { text-align: center; margin-left: 150px; }
        table { width: 100%; }
        td { padding: 5px; font-weight: bold; font-size: 16px; }
        input[type="text"], input[type="email"], textarea { width: 250px; }
        select { padding: 2px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>STUDENT REGISTRATION FORM</h2>
    <form method="POST">
        <table>
            <tr><td>FIRST NAME</td><td><input type="text" name="first_name"></td></tr>
            <tr><td>LAST NAME</td><td><input type="text" name="last_name"></td></tr>
            <tr>
                <td>DATE OF BIRTH</td>
                <td>
                    Day: <select name="day"><?php for($i=1;$i<=31;$i++) echo "<option>$i</option>"; ?></select>
                    Month: <select name="month">
                        <option value="01">Jan</option><option value="02">Feb</option><option value="03">Mar</option>
                        <option value="04">Apr</option><option value="05">May</option><option value="06">Jun</option>
                    </select>
                    Year: <select name="year"><?php for($i=1990;$i<=2026;$i++) echo "<option>$i</option>"; ?></select>
                </td>
            </tr>
            <tr><td>EMAIL ID</td><td><input type="email" name="email"></td></tr>
            <tr><td>MOBILE NUMBER</td><td><input type="text" name="mobile"></td></tr>
            <tr>
                <td>GENDER</td>
                <td>Male <input type="radio" name="gender" value="Male"> Female <input type="radio" name="gender" value="Female"></td>
            </tr>
            <tr><td>ADDRESS</td><td><textarea name="address" rows="4"></textarea></td></tr>
            <tr><td>CITY</td><td><input type="text" name="city"></td></tr>
            <tr><td>PIN CODE</td><td><input type="text" name="pin"></td></tr>
            <tr><td>STATE</td><td><input type="text" name="state"></td></tr>
            <tr>
                <td>COUNTRY</td>
                <td><select name="country"><option>India</option><option>Rwanda</option><option>Kenya</option></select></td>
            </tr>
            <tr>
                <td>HOBBIES</td>
                <td>
                    Drawing <input type="checkbox" name="hobbies[]" value="Drawing">
                    Singing <input type="checkbox" name="hobbies[]" value="Singing">
                    Dancing <input type="checkbox" name="hobbies[]" value="Dancing">
                    Sketching <input type="checkbox" name="hobbies[]" value="Sketching"><br>
                    Others <input type="checkbox"> <input type="text" name="other_hobby" style="width: 150px;">
                </td>
            </tr>

            <!-- QUALIFICATION SECTION -->
           
            <tr>
                <td colspan="2">
                    <b>QUALIFICATION</b>
                    <table border="0" style="margin-left: 0px; margin-top: 15px;">
                        <tr>
                            <th>Sl.No.</th>
                            <th>Examination</th>
                            <th>Board</th>
                            <th>Percentage</th>
                            <th>Year of Passing</th>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Class X</td>
                            <td><input type="text" name="board_x" maxlength="10"></td>
                            <td><input type="text" name="percent_x" maxlength="5" ></td>
                            <td><input type="text" name="year_x" maxlength="4"></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Class XII</td>
                            <td><input type="text" name="board_xii" maxlength="10"></td>
                            <td><input type="text" name="percent_xii" maxlength="5"></td>
                            <td><input type="text" name="year_xii" maxlength="4"></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Graduation</td>
                            <td><input type="text" name="board_grad" maxlength="10"></td>
                            <td><input type="text" name="percent_grad" maxlength="5"></td>
                            <td><input type="text" name="year_grad" maxlength="4"></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Masters</td>
                            <td><input type="text" name="board_mast" maxlength="10"></td>
                            <td><input type="text" name="percent_mast" maxlength="5"></td>
                            <td><input type="text" name="year_mast" maxlength="4"></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td style="font-size:11px;">(10 char max)</td>
                            <td style="font-size:11px;">(upto 2 decimal)</td>
                            <td></td>
                        </tr>
                    </table>
                </td>
            </tr>

            
            <tr>
                <td><b>COURSES<br>APPLIED FOR</b></td>
                <td>
                    BCA <input type="radio" name="course" value="BCA">
                    B.Com <input type="radio" name="course" value="B.Com">
                    B.Sc <input type="radio" name="course" value="B.Sc">
                    B.A <input type="radio" name="course" value="B.A">
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button type="submit" name="submit">Submit</button>
                    <button type="reset">Reset</button>
                </td>
            </tr>
        </table>
    </form>
</div>

</body>
</html>
