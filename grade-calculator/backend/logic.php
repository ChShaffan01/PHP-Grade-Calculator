    <?php
    if(isset($_POST['submit'])){
$first_Value = $_POST['first'];
$second_Value = $_POST['second'];
$answer = '';

function percentage($value1, $value2) {
    return ($value1 / $value2) * 100;
}

$persent = percentage($first_Value, $second_Value);

if($persent > 95){
    $answer = "Grade = A+";
}
elseif($persent > 90){
    $answer = "Grade = A";
}elseif($persent > 80){
    $answer = "Grade = B";
}elseif($persent > 70){
    $answer = "Grade = C";
}elseif($persent > 60){
    $answer = "Grade = D";
}else{
    $answer = "Grade = F";
}

   ?>
       <div class="div00" style="text-align: center; margin-top: 20px; font-size: 24px; color: #333; background: #f9f9f9; padding: 15px; border-radius: 8px; box-shadow: 4px 4px 8px 0px #ccc;">
    <?php 
    
    echo "The answer is : " .  $answer;
}

?>    </div><br>