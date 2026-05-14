$(document).ready(function(){
    // Start Navbar  
    
    // for navbutton 
    $('.navbuttons').click(function(){
        $('.navbuttons').toggleClass('changes');
    });
    
    // for navbar 
    $(window).scroll(function(){
        let getscrolly = $(this).scrollTop();
        // console.log(getscrolly);
    
        if(getscrolly >= 200){
            $('.navbar').addClass('navmenus');
        }else{
            $('.navbar').removeClass('navmenus');
        }
    });
    
    
    // End Navbar
    
    // Start Mission Section
    $(window).scroll(function(){
        let getscrolly = $(this).scrollTop();
        // console.log(getscrolly);
    
        if(getscrolly >= 650){
            $('.atheletes').addClass('fromlefts');
            $('.atheletestexts').addClass('fromrights');
        }else{
            $('.atheletes').removeClass('fromlefts');
            $('.atheletestexts').removeClass('fromrights');
        }
    
    })
    
    
    // End Mission Section 

    