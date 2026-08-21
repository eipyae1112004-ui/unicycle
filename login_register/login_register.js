/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/ClientSide/javascript.js to edit this template
 */


//const nextButton = document.getElementById('nextButton');
//const nextButton1 = document.getElementById('nextButton1');

//const form1 = document.getElementById('form1');
//const form2 = document.getElementById('form2');

//
//nextButton.addEventListener('click', () => {
//    form2.classList.add("active");
//});
//nextButton.addEventListener('click', () => {
//    form1.classList.remove("active");
//});
document.addEventListener('DOMContentLoaded', (event) => {
    console.log('DOM fully loaded and parsed');
    
    document.getElementById('nextButton').addEventListener('click', function(event){
        event.preventDefault();
        console.log('Next Button 1 clicked');
        document.getElementById('form2').classList.add('active');
        document.getElementById('form1').classList.remove('active');
    });

    document.getElementById('nextButton1').addEventListener('click', function(event){
        event.preventDefault();
        console.log('Next Button 2 clicked');
        document.getElementById('form2').classList.remove('active');
        document.getElementById('form3').classList.add('active');
    });

    document.getElementById('nextButton2').addEventListener('click', function(event){
        console.log('Submit button clicked');
        nextButton2.addEventListener('click', () => {
            container.classList.add("active");
        });
        nextButton2.addEventListener('click', () => {
            container.classList.remove("active");
        });
    });

    const container = document.getElementById('container');
    const registerBtn = document.getElementById('register');
    const loginBtn = document.getElementById('login');
    const nextButton2 = document.getElementById('nextButton2');
    const form3 = document.getElementById('form3');
    
    registerBtn.addEventListener('click', () => {
        container.classList.add("active");
    });

    loginBtn.addEventListener('click', () => {
        container.classList.remove("active");
    });
});