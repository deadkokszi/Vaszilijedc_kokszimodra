
function verifyemail(str){
    let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(pattern.test(str))
        return true;
    else
        return false;
}
