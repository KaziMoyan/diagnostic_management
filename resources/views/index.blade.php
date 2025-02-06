<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice Calling System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Optional Bootstrap Icons (if needed) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light text-center py-4">
<style>
    strong{
        font-size: 40px;
    }
</style>
<div class="container">
    <h2 class="text-primary mb-4">Voice Calling System</h2>
    <p id="current-user" class="alert alert-info">Waiting for the first call...</p>

    <button id="start-call" class="btn btn-success mb-4">Start Calling</button>

    <div id="rooms-container" class="row">
        <!-- Dynamically populated rooms will go here -->
    </div>
</div>

<!-- Bootstrap JS CDN (necessary for interactive components) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0pRlgVhQOg5DvhO4jYfdrq+fUodV6p5J6JJd4OxttCuLk4R6" crossorigin="anonymous"></script>

<script>
    $(document).ready(function () {
        let serials = {};
        let roomQueue = [];
        let currentRoomIndex = 0;
        function checkApiTrigger() {
            console.log('Checking API trigger...');  // Debugging log
            $.ajax({
                url: '/serials/check-trigger/' + {{ $branchId }},
                method: 'GET',
                success: function (data) {
                    console.log('API Response:', data);
                    if (data.trigger === 1) {
                        console.log('Trigger detected. Starting call...');
                        triggerStartCall();
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error checking API trigger:", error);
                }
            });
        }




        function triggerStartCall() {
            $("#start-call").trigger('click');
        }

        // Start the call when the button is clicked (by default or triggered)
        $("#start-call").click(function () {
            fetchSerials();
        });

        // Fetch serial data from server
        function fetchSerials() {
            console.log("Fetching serials...");

            $.ajax({
                url: '/serials/list/' + {{ $branchId }},
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    console.log("Fetched data:", data);

                    // Ensure the response is not empty or in an unexpected format
                    if (typeof data !== 'object' || $.isEmptyObject(data)) {
                        console.error("Invalid response format:", data);
                        $("#current-user").text("Invalid response format.");
                        return;
                    }

                    // Process the data, assuming it's grouped by rooms
                    serials = data;
                    roomQueue = Object.keys(serials);
                    currentRoomIndex = 0;

                    $("#current-user").text("Calling started...");
                    renderRooms(serials);
                    callNextRoom();  // Start calling rooms
                },
                error: function (xhr, status, error) {
                    console.error("Error fetching serials:", error);
                    $("#current-user").text("Error fetching serials.");
                }
            });
        }

        // Function to render rooms and users
        function renderRooms(data) {
            let container = $("#rooms-container");
            container.empty();

            for (let room in data) {
                let users = data[room];

                let roomHtml = `
                    <div class="col-md-4">
                        <div class="card border-primary mb-3">
                            <div class="card-header bg-primary text-white">Room ${room}</div>
                            <div class="card-body">
                                <ul class="list-group room-${room}">
                                    ${users.map(user => `<li class="list-group-item user-${user.id}">
                                        <strong>${user.serial_number}</strong> - ${user.status}
                                    </li>`).join('')}
                                </ul>
                            </div>
                        </div>
                    </div>
                `;
                container.append(roomHtml);
            }
        }

        // Function to start calling users in sequence for each room
        async function callNextRoom() {
            if (currentRoomIndex >= roomQueue.length) {
                console.log("All rooms processed.");
                $("#current-user").text("All calls completed.");
                return;
            }

            let currentRoom = roomQueue[currentRoomIndex];
            let users = serials[currentRoom];

            if (!users || users.length === 0) {
                currentRoomIndex++; // Skip to next room if no users
                callNextRoom(); // Recurse to next room
                return;
            }

            // Call all users in the current room
            await callRoomUsers(currentRoom);
        }

        // Function to call all users in the current room
        async function callRoomUsers(roomNo) {
            let users = serials[roomNo];

            // Announce the room
            $("#current-user").text(`Calling Room ${roomNo}`);
            await playAudio("{{ asset('voice') }}/room.mp3");
            await playRoomNumber(roomNo); // Play room number audio
            await playAudio("{{ asset('voice') }}/now.mp3");

            // Call each user in the room
            for (let i = 0; i < users.length; i++) {
                let user = users[i];
                console.log(`Calling User ${user.serial_number} in Room ${roomNo}`);
                $(".user-" + user.id).addClass("bg-warning");

                // Play audio sequence for each user
                await playCallAudio(user.serial_number, roomNo);

                $(".user-" + user.id).removeClass("bg-warning").addClass("bg-success text-white");

                if (i < users.length - 1) {
                    // Play "Next" audio after each user except the last one
                    await playAudio("{{ asset('voice') }}/next.mp3");
                }
            }

            currentRoomIndex++;  // Move to the next room
            callNextRoom();  // Proceed to the next room
        }

        // Function to play the audio for the room number
        async function playRoomNumber(roomNumber) {
            let rooms = roomNumber.toString().split('');
            for (let room of rooms) {
                await playAudio("{{ asset('voice') }}/" + room + ".mp3");
            }
        }

        // Function to play call audio for the user in a room
        async function playCallAudio(serialNumber, roomNumber) {
            let digits = serialNumber.toString().split('');

            // Sequence of audio files to be played
            let audioFiles = [

                ...digits.map(digit => `{{ asset('voice') }}/${digit}.mp3`), // User's serial number
            ];

            // Play the audio files in sequence with a small delay
            for (let i = 0; i < audioFiles.length; i++) {
                await playAudio(audioFiles[i]);
                // Adding a small delay between each audio file (adjust as needed)
                await delay(300);  // Delay in milliseconds (300ms = 0.3 seconds)
            }
        }

        // Function to play audio and return a promise
        function playAudio(filePath) {
            return new Promise(resolve => {
                let audio = new Audio(filePath);

                // Ensure that audio starts playing
                audio.play().then(() => {
                    audio.onended = resolve;
                    audio.onerror = (err) => {
                        console.error('Audio error:', err);
                        resolve();  // Resolve in case of error, to avoid blocking the sequence
                    };
                }).catch((err) => {
                    console.error('Playback failed:', err);
                    resolve();  // Resolve if playback fails
                });
            });
        }
        setInterval(checkApiTrigger, 5000);
        // Delay function (returns a promise that resolves after a given time)
        function delay(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }


    });
</script>

</body>
</html>
