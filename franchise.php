<?php
session_start();
require_once './utils.php';
require_once './config.php';
require_once './connect.php';
require_once './layout/header.php';
?>
<body>
    <div class="main-content">
        <div class="content-1">
            <img class="mt-3" style="height: 200px;" src="./assets/img/logo.png">
            <h1>Franchise Opportunities</h1>
        </div>
        <div class="content-2">
            <h3>Franchise Steps:</h3>
            <ul>
                <li>Fill out the <a href="#franchise">inquiry form</a></li>
                <li>Shale-Pizza will contact you via email or phone</li>
                <li>Schedule to Interview</li>
                <li>Receive franchise disclosure document (FDD)</li>
                <li>Look for the best possible store location</li>
                <li>Sign franchise agreement and lease for the approved store location</li>
                <li>Store Renovation</li>
                <li>Training Program</li>
                <li>Grand Opening</li>
                <li>Continuous support from Shale-Pizza</li>
            </ul>
        </div>
        <div class="content-3 d-flex">
            <div class="content-3-inner1">
                <h3>Initial capital requirements:</h3>
                <ul>
                    <li>Kiosk inside shopping malls: $150,000 to $200,000</li>
                    <li>In-line store inside shopping malls: $280,000 to $350,000</li>
                    <li>Strip mall stores: $170,000 to $220,000</li>
                </ul>
            </div>
            <div class="content-3-inner-2">
                <h3>Franchise initial fees:</h3>
                <h5>Franchisee Fees: $40,000</h5>
                <h5>Training Fees: $8,000 including:</h5>
                <ul>
                    <li>Training programs at the Franchisor’s store</li>
                    <li>Grand opening training: Shale-Pizza managers will be present on site</li>
                    <li>Continuously support annually</li>
                </ul>
                <h5>Equipment Cost: $25,000 to $35,000 depends on size</h5>
            </div>
        </div>
        <div class="form-wrap">
            <div class="alligment_start">
                <div class="text_1">
                    <h1>Franchise inquiry form</h1>
                </div>
                <div id="">
                    <form class="clearfix-2" method="post">
                        <div class="contact-message"></div>
                        <div class="row">
                            <div class="col-md-12 ">
                                <input required type="text" id="contact_name_1" class="contact_form_input" value=""
                                    name="contact_name_1" placeholder="Your name">
                            </div>
                            <div class="col-md-12 ">
                                <input required type="email" id="contact_email_1" class="contact_form_input" value=""
                                    name="contact_email_1" placeholder="Your e-mail">
                            </div>
                            <div class=" col-md-12 ">
                                <input required type="text" id="contact_phone_1" class="contact_form_input" value=""
                                    name="contact_phone_1" placeholder="Your phone">
                            </div>
                            <div class="col-md-12 ">
                                <textarea required style="min-width: 768px; min-height: 150px;" name="contact_message_1"
                                    id="contact_message_1" class="contact_message contact_form_input"
                                    placeholder="Your message"></textarea>
                            </div>
                        </div>
                        <div class="contact_bottom_container">
                            <button type="submit" class="contact_submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = $_POST["contact_name_1"];
        $email = $_POST["contact_email_1"];
        $phone = $_POST["contact_phone_1"];
        $msg = $_POST["contact_message_1"];

        $sql = "INSERT INTO franchise_contact (name, email, phone,message) VALUES ('$name', '$email', '$phone','$msg')";

        if ($conn->query($sql) === TRUE) {
            echo "Data inserted successfully.";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    $conn->close();
    ?>
    <?php
    require_once './layout/footer.php';
    ?>
</body>

</html>