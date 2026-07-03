$(function () {
    let authBtn = document.querySelector('.icon-box-link')
    let authBtnPop = document.querySelector('.popup-auth');
    let leftPanelAuthBtn = document.querySelector('.left_panel .icon-box-link')
    let leftAuthBtnPop = document.querySelector('.head .auth_form .popup-auth')
    if (authBtn.classList.contains('user-link')) {
        document.body.addEventListener('click', function (e) {
            if (authBtnPop.classList.contains('active') && !e.target.classList.contains('popup-auth')) {
                authBtnPop.classList.remove('active')
            }
            if (leftAuthBtnPop.classList.contains('active') && !e.target.classList.contains('popup-auth')) {
                leftAuthBtnPop.classList.remove('active')
            }
        })
        authBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            authBtnPop.classList.add('active')
        })
        leftPanelAuthBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            leftAuthBtnPop.classList.add('active')
        })
    }
})