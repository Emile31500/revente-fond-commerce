let cesionPrice = document.getElementById('cesion-price')
let cesionPriceForm = document.getElementById('cesion-price-form')
let resultZone = document.getElementById('result-zone')

let resultZoneTaxDep = document.querySelector("#result-taxe-dep-zone")
let resultZoneCommune = document.querySelector("#result-taxe-commune-zone")
let resultZoneBudg = document.querySelector("#result-droit-budgetaire-zone")

cesionPriceForm.addEventListener('submit', function(e){

    e.preventDefault();

    let price = cesionPrice.value

    let tauxDroitBudgetaire = 0;
    let tauxTaxeDepartementale = 0;
    let tauxTaxeCommunale = 0;
    let droitBudgetaire;
    let taxeDepartementale;
    let taxeCommunale;

    if (price != 0) {

        if (price > 23000 && price <= 107000) {

        tauxDroitBudgetaire = 2
        tauxTaxeDepartementale = 0.6
        tauxTaxeCommunale = 0.4

        } else if (price >= 107000 && price <= 200000) {

            tauxDroitBudgetaire =0.6
            tauxTaxeDepartementale = 1.4
            tauxTaxeCommunale = 1

        } else if (price > 200000) {

            tauxDroitBudgetaire = 2,6
            tauxTaxeDepartementale = 1,4
            tauxTaxeCommunale = 1

        } else {

            tauxDroitBudgetaire = 0;
            tauxTaxeDepartementale = 0;
            tauxTaxeCommunale = 0;

        }

        droitBudgetaire = ((price * tauxDroitBudgetaire)/100);
        taxeDepartementale = ((price * tauxTaxeDepartementale)/100);
        taxeCommunale = ((price * tauxTaxeCommunale)/100);

        resultZone.innerHTML = (droitBudgetaire+taxeDepartementale+taxeCommunale).toFixed(1);
        resultZoneTaxDep.innerHTML = taxeDepartementale.toFixed(1);
        resultZoneCommune.innerHTML = taxeCommunale.toFixed(1);
        resultZoneBudg.innerHTML = droitBudgetaire.toFixed(1);


    } else {

        resultZone.innerHTML = '...'
        resultZoneTaxDep.innerHTML = '...'
        resultZoneCommune.innerHTML = '...'
        resultZoneBudg.innerHTML = '...'

    }

});
