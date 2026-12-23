//name surname class grade if-else อายุตั้งแต่ 20 คือบรรลุนิติภาวะแล้ว วันในสัปดาห์ที่เกิด(switch case) ใช้อย่างน้อยคือ > < = !=
<html>
<body>

<?php
echo 'My name is Supitcha Yeeviriyakul 6830202485';
echo '<br/>Year: 2';
echo '<br/>Digital Science and Technology Major';
$age = (4 * 10) / 4 + (15 - 5);
$birthDay = "Thursday";

if ($age > 20) {
    echo "<br/>Age $age years: an adult (more than 20 years)<br/>";
} elseif ($age == 20) {
    echo "<br/>Age $age years: You are of legal age (20 full years old)<br/>";
} elseif ($age < 20 && $age != 0) {
    echo "<br/>Age $age: You are not of legal age.<br/>";
} else {
    echo "<br/>Not corrected<br/>";
}
echo 'Grade 3.39';

switch ($birthDay) {
    case "Monday":
        echo "<br/>Born on Monday (Yellow)<br/>";
        break;
    case "Tuesday":
        echo "<br/>Born on Tuesday (Pink)<br/>";
        break;
    case "Wednesday":
        echo "<br/>Born on Wednesday (Green)<br/>";
        break;
    case "Thursday":
        echo "<br/>Born on Thursday (Orange)<br/>";
        break;
    case "Friday":
        echo "<br/>Born on Friday (Blue)<br/>";
        break;
    case "Saturday":
        echo "<br/>Born on Saturday (Purple)<br/>";
        break;
    case "Sunday":
        echo "<br/>Born on Sunday (Red)<br/>";
        break;
    default:
        echo "<br/>Birth day not found<br/>";
        break;
}
?> 

</body>
</html>