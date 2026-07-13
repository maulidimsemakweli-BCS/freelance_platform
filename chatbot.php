<?php
if (isset($_POST['message'])) {
    $userMessage = strtolower(trim($_POST['message']));
    $botReply = "Samahani, sijakuelewa. Tafadhali jaribu tena.";

    if (strpos($userMessage, 'jinsi ya kujisajili') !== false) {
        $botReply = "Ili kujisajili, bonyeza 'Sign Up' kisha jaza taarifa zako!";
    } elseif (strpos($userMessage, 'mfumo huu unafanya nini') !== false) {
        $botReply = "Mfumo huu unakuwezesha ku-post kazi zako na kupata wateja kama Fiverr!";
    } elseif (strpos($userMessage, 'hello') !== false || strpos($userMessage, 'hi') !== false) {
        $botReply = "Hello! Karibu Fiverr Clone 😊. Naweza kukusaidiaje leo?";
    }

    echo $botReply;
}
?>
