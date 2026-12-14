const filters = [...document.querySelectorAll('.cvtech__filter')]
filters.forEach((e) => {
    e.addEventListener('click', function() {
        e.classList.toggle('cvtech__filter--clicked')
        e.classList.toggle('blue')
    })
})