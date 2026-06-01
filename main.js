// code for media screen toggle
function openNavBar() {
        document.getElementById("navBar").style.display = "block";
}

function closeNavBar() {
        document.getElementById("navBar").style.display = "none";
}

function alertLink() {
        document.getElementById('hospitalLink');
        alert("Hello, Create an account to get complete access to this site! ")
}


// code for password validation for medium screen
function validate() {
    var dat=document.getElementById('pas').value;
    var bet=document.getElementById('cpas').value;
        if(dat!=bet)
        {
            document.getElementById('vert').innerHTML="Passwords not matched please verify.";
            return false;
        }
        return true;
}

// // Code for AI ui navigations

// // Show the chatbot after 5 seconds
// window.onload = function() {
//     // setTimeout(function() {
//     //     document.getElementById('chatbot-container').style.display = 'flex';
//     // }, 8000);
//     setTimeout(function() {
//         var botResponse = respondToMessage(message);
//         chatBox.innerHTML += '<div class="bot-message">' + botResponse + '</div>';
//         chatBox.scrollTop = chatBox.scrollHeight;
//     }, 1000);
// };

// // Toggle chatbot visibility
// function toggleChat() {
//     const container = document.getElementById('chatbot-container');
//     if (container.style.display === 'none' || container.style.display === '') {
//         container.style.display = 'flex';
//     } else {
//         container.style.display = 'none';
//     }
// }

// // Handle user input
// document.getElementById('user-input').addEventListener('keypress', function(e) {
//     if (e.key === 'Enter') {
//         const userInput = e.target.value;
//         if (userInput.trim() !== '') {
//             const chatContent = document.getElementById('chat-content');
//             const userMessage = document.createElement('div');
//             userMessage.className = 'message user-message';
//             userMessage.textContent = userInput;
//             chatContent.appendChild(userMessage);

//             // Basic bot responses
//             const botResponse = getBotResponse(userInput);
//             const botMessage = document.createElement('div');
//             botMessage.className = 'message bot-message';
//             botMessage.textContent = botResponse;
//             chatContent.appendChild(botMessage);

//             // Scroll to the bottom
//             chatContent.scrollTop = chatContent.scrollHeight;

//             // Clear user input
//             e.target.value = '';
//         }
//     }
// });

// // Simple function to return bot responses
// function getBotResponse(input) {
//     const responses = {
//         'hi': 'Hello! How can I assist you?',
//         'how are you': 'I am just a bot, but I am here to help!',
//         'what is your name': 'I am a simple chatbot.',
//         'bye': 'Goodbye! Have a great day!',
//         "what are your working hours": "We are open 24/7 to assist you with your healthcare needs.",
//         "where are you located": "We are located at Health Reach Center, Buea.",
//         "what services do you offer": "We offer a range of healthcare services including consultations, emergency care, and hospital referrals.",
//         "how can i make an appointment": "You can make an appointment by calling us at (+237) 652-471-955 or visiting our website.",
//         "hi":"hello you are welcome to HRI a place to help you get the best health care you need. what can i do for you.",
//         "how can i go about the system":"Our site provides you with list of highly rated hospitals and some other functionalities on how to get the best that suites you. Create an account to start",
//         "how can i create an account":"To create an accout, click on the Sign-In button and register either as User or Staff",
//         "emergency number":"contact HRI 680532180,670245512",
//         "good bye":"you are welcome have a nice time with us bye.",
//         "thanks for your help":"always feel free to come to me for help i am here for you",
//         "hello":"hi i'm here for you what can i do for you",
//         "what can you do":"i can help you navigate the system by giving you direction",
//         'how can i use you':'ask any question of your choice',
//         "how can an account be created":"To create an accout, click on the Sign-In button and register.",
//         "who trianed you?":"I was trained by the HRI awesome team as an offline system navigator bot for all users.",
//     };
//     return responses[input.toLowerCase()] || 'Sorry, I did not understand that.';
// }
