<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2> Enter your info for predication</h2>

    <form method="post" action="">
        <label> Name: <input type="text" name="name" required></label><br><br>
        <label> Email: <input type="email" name="email" required></label><br><br>
        <label> Date of birth: <input type="date" name="dob" required></label><br><br>
        <label> Country: <select name="country" required>
             <option value="">Select</option>
             <option>India</option>
             <option>America</option>
             <option>Russia</option>
             <option>Singapore</option>
        </select>
</label> <br><br>
       <input type="submit" value="Get Funny Predictions">
    </form>
    <?php   
     if ($_SERVER["REQUEST_METHOD"]=== "POST")
   {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $dob = htmlspecialchars($_POST['dob']);
    $country = htmlspecialchars($_POST['country']);

    //Age prediction
    $ageResponse = file_get_contents("https://api.agify.io/?name=". urlencode($name));
    $ageData = json_decode($ageResponse, true);
    $predictedAge = $ageData['age']?? 'unknown';

    //advice
    $adviceResponse = file_get_contents("https://api.adviceslip.com/advice");
    $adviceData = json_decode($adviceResponse,true);
    $advice = $adviceData['slip']['advice']?? 'stay awesome!';

    //image eg:dog
    $dogResponse = file_get_contents("https://dog.ceo/api/breeds/image/random");
    $dogData = json_decode($dogResponse, true);
    $dogImage = $dogData['message']?? '';

    // joke
    $jokeResponse = file_get_contents("https://v2.jokeapi.dev/joke/Any");
    $jokeData = json_decode($jokeResponse, true);
      if ($jokeData['type'] === 'single'){
        $joke = $jokeData['joke'];
      }else{
        $joke = $jokeData['setup']. "". $jokeData['delivery'];
      }
      
      echo "<h2>Funny predictions</h2>";
      echo "<p><strong>User's Name:<strong> $name</p>";
      echo "<p><strong>Predicted Age: <strong> We predict you are $predictedAge years old, $name!</p>";
      echo "<p><strong>Random Advice: <strong> \"$advice\"</p>";
      echo "<p><strong>Ramdom image: <strong><br><img src='$dogImage' alt='image'width='100'</p>";
      echo "<p><strong>Random joke: <strong> \"$joke\"</p>";
   } ?>

</body>
</html>