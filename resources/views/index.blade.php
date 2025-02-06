<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice Calling System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fa;
        }
        .container {
            max-width: 600px;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            border-radius: 5px;
        }
        .card {
            margin-top: 20px;
        }
        .call-button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .call-button:hover {
            background-color: #218838;
        }
        .call-status {
            font-size: 18px;
            font-weight: bold;
            color: #6c757d;
        }
        .user-list {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .user-item {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .user-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="header text-center">
        <h2>Voice Calling System</h2>
        <p class="call-status" id="current-user">Waiting for the first call...</p>
    </div>

    <div class="card">
        <div class="card-body text-center">
            <button id="start-call" class="call-button">Start Calling</button>
        </div>
    </div>

    <div class="user-list" id="user-list"></div>
</div>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        let serials = []; // This will hold the serial data

        // Trigger the fetch and call process when user clicks "Start Calling"
        $("#start-call").click(function () {
            fetchSerials(); // Fetch serials and start calling
        });

        // Fetch serials from the backend (Laravel API)
        function fetchSerials() {
            console.log("Fetching serials..."); // Debugging log for API call
            $.ajax({
                url: '/serials/list/' + {{ $branchId }}, // Ensure branchId is being passed correctly
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    console.log("Fetched data:", data); // Debugging log to see the data
                    if (data.length === 0) {
                        console.log("No data returned from API.");
                        $("#current-user").text("No users found.");
                    } else {
                        serials = data; // Store fetched serials in an array
                        displayUsers(serials); // Display the first 10 users in the list
                        $("#current-user").text("Calling..."); // Set initial text
                        startCalling(); // Automatically start calling when serials are fetched
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error fetching serials:", error); // Show the error in the console
                    $("#current-user").text("Error fetching serials.");
                }
            });
        }

        // Display users on the page
        function displayUsers(users) {
            const userList = $("#user-list");
            userList.empty(); // Clear any existing data

            users.forEach(user => {
                const listItem = $("<div>").addClass("user-item")
                    .text(`User ID: ${user.serial_number}, Status: ${user.status}`);
                userList.append(listItem);
            });
        }

        // Play audio for the current user
        function callUser(serialNumber, roomNumber) {
            $("#current-user").text("Calling: " + serialNumber);

            const digits = serialNumber.toString().split('');
            const rooms = roomNumber.toString().split('');

            // Helper function to play audio and return a promise
            function playAudio(filePath) {
                return new Promise((resolve, reject) => {
                    let audio = new Audio(filePath);
                    audio.play();
                    audio.onended = resolve; // Resolve when audio ends
                    audio.onerror = reject; // Reject if an error occurs
                });
            }

            // Step 1: Play the "now.mp3" sound
            playAudio("{{ asset('voice') }}/now.mp3").then(() => {
                console.log("Playing now sound: now.mp3");

                // Step 2: Play the serial number digits (e.g., 107)
                let serialDelay = 0;
                const playSerialDigits = async () => {
                    for (let i = 0; i < digits.length; i++) {
                        await new Promise(resolve => {
                            setTimeout(() => {
                                playAudio("{{ asset('voice') }}/" + digits[i] + ".mp3").then(() => {
                                    console.log(`Playing digit: ${digits[i]}`);
                                    resolve();
                                }).catch(error => {
                                    console.error(`Error playing digit ${digits[i]}:`, error);
                                    resolve(); // Continue even if there's an error
                                });
                            }, serialDelay);
                            serialDelay += 250; // 1 second delay between digits
                        });
                    }

                    // Step 3: Play the "next.mp3" separator sound
                    await playAudio("{{ asset('voice') }}/next.mp3");
                    console.log("Playing separator sound: next.mp3");

                    // Step 4: Play the next serial number
                    let nextSerial = serials[1].serial_number; // Get next serial dynamically
                    const nextDigits = nextSerial.toString().split('');
                    let nextSerialDelay = serialDelay;

                    for (let i = 0; i < nextDigits.length; i++) {
                        await new Promise(resolve => {
                            setTimeout(() => {
                                playAudio("{{ asset('voice') }}/" + nextDigits[i] + ".mp3").then(() => {
                                    console.log(`Playing next serial digit: ${nextDigits[i]}`);
                                    resolve();
                                }).catch(error => {
                                    console.error(`Error playing next serial digit ${nextDigits[i]}:`, error);
                                    resolve(); // Continue even if there's an error
                                });
                            }, nextSerialDelay);
                            nextSerialDelay += 250; // 1 second delay between digits
                        });
                    }

                    // Step 5: Play the "room.mp3" sound
                    await playAudio("{{ asset('voice') }}/room.mp3");
                    console.log("Playing room sound: room.mp3");

                    // Step 6: Play the room number
                    let roomDelay = nextSerialDelay;
                    for (let i = 0; i < rooms.length; i++) {
                        await new Promise(resolve => {
                            setTimeout(() => {
                                playAudio("{{ asset('voice') }}/" + rooms[i] + ".mp3").then(() => {
                                    console.log(`Playing room digit: ${rooms[i]}`);
                                    resolve();
                                }).catch(error => {
                                    console.error(`Error playing room digit ${rooms[i]}:`, error);
                                    resolve(); // Continue even if there's an error
                                });
                            }, roomDelay);
                            roomDelay += 250; // 1 second delay between room digits
                        });
                    }
                };

                // Start playing serial digits
                playSerialDigits().catch(error => {
                    console.error("Error during playback:", error);
                });
            }).catch(error => {
                console.error("Error playing now.mp3:", error);
            });
        }


        // Start calling logic
        function startCalling() {
            if (serials.length === 0) return; // No serials to process

            // Find the first user with status "pending"
            const firstPendingUser = serials.find(user => user.status === 'Pending');

            if (firstPendingUser) {
                console.log("First pending user found:", firstPendingUser); // Debugging log
                callUser(firstPendingUser.serial_number, firstPendingUser.room_no);
                $("#current-user").text(`Calling: ${firstPendingUser.serial_number}`); // Display the current calling user
            } else {
                console.log("No users with pending status."); // Log if no pending user is found
                $("#current-user").text("No users with pending status.");
            }
        }
    });
</script>

</body>
</html>
