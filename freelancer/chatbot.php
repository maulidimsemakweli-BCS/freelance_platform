<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Freelancer Assistant Chatbot</title>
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
    a.back-link { display: block; margin: 15px auto; text-align: center; color: #1dbf73; text-decoration: none; font-weight: bold; }
    a.back-link:hover { text-decoration: underline; }
  </style>
</head>
<body>
<div class="chat-container">
  <h2>💬 Freelancer Assistant Chatbot</h2>
  <div class="chat-box" id="chatBox">
    <div class="bot">👋 Hello! I can assist you with managing your freelance tasks. Try asking questions like:<br>
    - How do I receive orders?<br>
    - How can I check my payments?<br>
    - How to communicate with clients?<br>
    - What services can I offer?<br>
    - How long do projects take?</div>
  </div>

  <form id="chatForm">
    <input type="text" id="userInput" placeholder="Ask a question..." required>
    <button type="submit">Send</button>
  </form>
</div>

<a href="dashboard.php" class="back-link">← Back to Dashboard</a>

<script>
  const form = document.getElementById('chatForm');
  const chatBox = document.getElementById('chatBox');

  const responses = {
    "receive orders": "You will get order notifications in your dashboard under 'Orders'. Make sure to check regularly and respond promptly.",
    "check payments": "Payments are available to view under the 'Payments' section in your dashboard once clients have completed payment.",
    "communicate": "Use the 'Messages' tab in your dashboard to communicate directly with clients about their projects.",
    "services": "You can offer services such as web development, graphic design, content writing, and SEO optimization.",
    "project duration": "Project timelines vary but typically range from 1 to 4 weeks depending on the scope. Always agree timelines with clients upfront."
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

    // Search for matching response (case insensitive)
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
</body>
</html>
