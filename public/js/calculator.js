function calculateCost(){
 
    let travelers =

    parseInt(

        document.getElementById(

            'travelers'

        ).value

    );
 
    let days =

    parseInt(

        document.getElementById(

            'days'

        ).value

    );
 
    if(

        isNaN(travelers) ||

        travelers <= 0

    ){
 
        alert(

        "Invalid Travelers"

        );
 
        return;

    }
 
    if(

        isNaN(days) ||

        days <= 0

    ){
 
        alert(

        "Invalid Days"

        );
 
        return;

    }
 
    let baseCost =

    baseCostMap[costLevel];
 
    let total =

    Math.round(

        baseCost *

        travelers *

        (days / 7)

    );
 
    document.getElementById(

        'totalCost'

    ).innerHTML =

    "Estimated Cost : $" + total;

}
 