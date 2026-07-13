<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Client Assistant Chatbot</title>
  <meta charset="UTF-8">
  <style>
    body { font-family: Arial, sans-serif; background: #f8f8f8; margin: 0; padding: 0; }
    .chat-container { max-width: 800px; margin: 50px auto; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); padding: 20px; }
    h2 { color: #1dbf73; text-align: center; }
    .chat-box { border: 1px solid #ccc; padding: 15px; height: 400px; overflow-y: auto; background: #fefefe; margin-bottom: 20px; }
    .user { text-align: right; color: #333; margin: 10px 0; }
    .bot { text-align: left; color: #1dbf73; margin: 10px 0; }
    form { display: flex; gap: 10px; }
    input[type=text] { flex: 1; padding: 10px; border-radius: 6px; border: 1px solid #ccc; }
    button { padding: 10px 20px; background: #1dbf73; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    button:hover { background: #159d5b; }
  </style>
</head>
<body>
<div class="chat-container">
  <h2>💬 Ask Assistant</h2>
  <div class="chat-box" id="chatBox">
    <div class="bot">👋 Hello! I can help you understand how this system works. Try asking questions like:<br>
    - How to order a gig?<br>
    - How can I pay?<br>
    - Where can I message freelancer?</div>
  </div>

  <form id="chatForm">
    <input type="text" id="userInput" placeholder="Ask a question..." required>
    <button type="submit">Send</button>
  </form>
</div>

<script>
  const form = document.getElementById('chatForm');
  const chatBox = document.getElementById('chatBox');

  const responses = {
    "how to order": "To order a gig, go to 'Browse Gigs' and click 'Order Now' on the gig you want.",
    "how can i pay": "To pay, go to the 'Make Payment' section from your dashboard menu after ordering.",
    "message": "You can send messages to freelancers using the 'Messages' section in your dashboard.",
    "rate": "Go to 'Rate Freelancer' to rate someone you've worked with.",
    "post request": "Use the 'Post Request' section to ask for a custom gig from freelancers."
  };

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const userText = document.getElementById('userInput').value.trim();
    if (!userText) return;

    // Show user question
    const userDiv = document.createElement('div');
    userDiv.className = 'user';
    userDiv.innerText = "🙋‍♂️ " + userText;
    chatBox.appendChild(userDiv);

    // Search for matching response
    let reply = "🤖 Sorry, I don't understand. Try asking something else.";
    for (const key in responses) {
      if (userText.toLowerCase().includes(key)) {
        reply = "🤖 " + responses[key];
        break;
      }
    }

    // Show bot response
    const botDiv = document.createElement('div');
    botDiv.className = 'bot';
    botDiv.innerText = reply;
    chatBox.appendChild(botDiv);
    chatBox.scrollTop = chatBox.scrollHeight;

    document.getElementById('userInput').value = '';
  });
</script>
</body> <a href="dashboard.php">← Back to Dashboard</a>
</html>
