/* menu bar function start from here */        
          function toggleBlink() {
              // Add the 'blink' class to trigger the animation
               const eyes = document.querySelector('.eyes');
              
               eyes.classList.add('blink');

              // Remove the 'blink' class after 3 seconds (animation duration)
              setTimeout(() => {
                  eyes.classList.remove('blink');
              }, 2000); // 3000ms = animation duration
          }

          // Call toggleBlink every 5 seconds (5000ms)
          setInterval(toggleBlink, 3000);

/* menu bar function start from here */

