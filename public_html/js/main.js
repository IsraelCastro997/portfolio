window.addEventListener('scroll',function () {
    let animate = this.document.getElementById('animado');
    let positionObj1 = animate.getBoundingClientRect().top;
   
    let sizeWindow = this.window.innerHeight/3.5;

    if (positionObj1 < sizeWindow) {
        animate.style.display = 'flex';
        animate.style.animation = 'mover 2s cubic-bezier(0, 0.58, 0.58, 1) 0s';
        // animation: 2s  1 normal none running mover;

    }
});