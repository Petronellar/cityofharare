<?php
// Reads the variables sent via POST AI gateway
$sessionId = $_POST["session "];
$serviceCode = $_POST["serviceCode"];
$phoneNumber = $_POST["phoneNumber"];
$text = $_POST["text"];

if ($text == ""){
    // This is the first request> Note how we start the request with CON
    $response = "CON Welcome to City Of Harare, how may we help you \n?";
    $response = "1. Pay Water\n";
    $response = "2. Pay Rates\n";
    $response = "3. Check Amount Due";
} else if ($text == "1") {
    // Business logic for the first level response   
    $response = "CON Choose the payment method you would like to use\n";
    $response = "1. Ecocash\n";
    $response = "2. Pay with card";

} elseif ($text == "2"){
    // Business logic for the first level response
    $response = "CON Choose the paymentmethod you would like to use\n"; 
    $response = "1.Ecocash\n";
    $response = "2. Pay with card";
}elseif ($text == "3"){
  // Business logic for the first level response
  //This is a terminal request. Note how we start with END
  $response = "END Your amount due is ".$amountdue;
    
}elseif ($text == 1*1){
    // This is a second level response where the user selected 1 in the first instance
    $response = "CON PLEASE ENTER YOUR MOBILE NUMBER";
}elseif ($text == 1*2){
    // This is a second level response where the user selected 1 in the first instance
    $response = "CON PLEASE ENTER YOUR ACCOUNT NUMBER";
}elseif ($text == 2*1){
 // This is a second level response where the user selected 2 in the first instance
 $response = "CON PLEASE ENTER YOUR MOBILE NUMBER";   
}elseif ($text == 2*2){
    // This is a second level response where the user selected 2 in the first instance
    $response = "CON PLEASE ENTER YOUR ACCOUNT NUMBER";
}
//echo the response to the API. The response depends on the statement that is fulfilled in each instance
header('Content-type; text/plain');
echo $response;
?>