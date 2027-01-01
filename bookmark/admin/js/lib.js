export let animation = anime({
    targets: '.letter',
    opacity: 1,
    translateY: 10, 
    rotate: {
      value: 360,
      duration: 2000,
      easing: 'easeInExpo'
    }, 
    scale: anime.stagger([1, 1], {from: 'center'}), 
    delay: anime.stagger(100, {start: 1000}), 
    translateX: [-30, 0]
});                
  

export function changeBgColor() {
    $('.change-bg-color-animation').animate({ backgroundColor: "#b4e09f" }, 5000) //мятный
                                   .animate({ backgroundColor: "#859640" }, 5000) // хаки
                                   .animate({ backgroundColor: "#4f8096" }, 5000) //тёмно голубой
                                   .animate({ backgroundColor: "#859640" }, 5000) // хаки
                                   .animate({ backgroundColor: "#b4e09f" }, 5000) //мятный
                                   .animate({ backgroundColor: "#edeab7" }, 5000, changeBgColor); //слоновая кость
}

 
  
export function changeTextColor()
  {
    $(".change-color-animation").animate({color:"#3e2ba1"},  5000,) //пурпурный
                                .animate({color: "#f2f5e7"},  5000,) //светлый картон
                                .animate({color: "#f4f8f9"},  5000,) //светлый серый
                                .animate({color: "#f2f5e7"},  5000,)  //светлый картон
                                .animate({color:"#3e2ba1"},  5000,) //пурпурный
                                .animate({color: "#482ba1"},  5000, changeTextColor); //розово-пурпурный
}

  const spans = document.querySelectorAll('.word span');

export function animateAboutMe()
  {
    spans.forEach((span, idx) => {
    span.addEventListener('click', (e) => {
      e.target.classList.add('active');
    });
    span.addEventListener('animationend', (e) => {
      e.target.classList.remove('active');
    });
    
    // Initial animation
    setTimeout(() => {
      span.classList.add('active');
    }, 750 * (idx+1))
  });
}

export function tiltPics()
  {
  $('.tilt').tilt({
    maxTilt:        20,
    perspective:    1000,   // Transform perspective, the lower the more extreme the tilt gets.
    easing:         "cubic-bezier(.03,.98,.52,.99)",    // Easing on enter/exit.
    scale:          1,      // 2 = 200%, 1.5 = 150%, etc..
    speed:          300,    // Speed of the enter/exit transition.
    transition:     true,   // Set a transition on enter/exit.
    axis:           null,   // What axis should be disabled. Can be X or Y.
    reset:          false,   // If the tilt effect has to be reset on exit.
    glare:          false,  // Enables glare effect
    maxGlare:       1       // From 0 - 1.
})
}

const navBar = document.getElementById("mainNav");
const footer = document.getElementById("theFooter");


export function setNavBarGradient() {
    navBar.style.background = "linear-gradient(90deg, #501136, #f09f99, #4f5c96)";
}

export function setFooterGradient() {
  footer.style.background = "linear-gradient(90deg, #4f5c96, #f09f99, #501136)";
}
