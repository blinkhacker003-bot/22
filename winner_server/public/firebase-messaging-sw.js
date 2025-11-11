/*
Give the service worker access to Firebase Messaging.
Note that you can only use Firebase Messaging here, other Firebase libraries are not available in the service worker.
*/
importScripts('https://www.gstatic.com/firebasejs/7.23.0/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/7.23.0/firebase-messaging.js');

/*
Initialize the Firebase app in the service worker by passing in the messagingSenderId.
* New configuration for app@pulseservice.com
*/
firebase.initializeApp({
    apiKey: "AIzaSyDS1JXObbWJ4iBDoqmzQi793P9Ru9Hts58",
    authDomain: "winner2d3d-48289.firebaseapp.com",
    databaseURL: "https://winner2d3d-48289-default-rtdb.asia-southeast1.firebasedatabase.app",
    projectId: "winner2d3d-48289",
    storageBucket: "winner2d3d-48289.appspot.com",
    messagingSenderId: "362861980031",
    appId: "1:362861980031:web:b8984adb623126441a524a",
    measurementId: "G-B3V0DG3FWV"
});


/*
Retrieve an instance of Firebase Messaging so that it can handle background messages.
*/
const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function (payload) {
    console.log(
        "[firebase-messaging-sw.js] Received background message ",
        payload,
    );
    /* Customize notification here */
    const notificationTitle = "Background Message Title";
    const notificationOptions = {
        body: "Background Message body.",
        icon: "/itwonders-web-logo.png",
    };

    return self.registration.showNotification(
        notificationTitle,
        notificationOptions,
    );
});


