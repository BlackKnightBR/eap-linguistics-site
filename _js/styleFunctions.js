const dropdown1 = document.querySelector('#services')
const menu1 = document.querySelector('.drop2')
var visivel1 = false

dropdown1.addEventListener('click', () => {
    if (visivel1) {
        menu1.style.display = 'none'
        visivel1 = false
    } else {
        menu1.style.display = 'list-item'
        visivel1 = true
    }
})

const dropdown2 = document.querySelector('#lesIndustries')
const menu2 = document.querySelector('.drop1')
var visivel2 = false

dropdown2.addEventListener('click', () => {
    if (visivel2) {
        menu2.style.display = 'none'
        visivel2 = false
    } else {
        menu2.style.display = 'list-item'
        visivel2 = true
    }
})

const texto = document.querySelector('#caixaDeTexto')
const english = document.querySelector('#english')
const portuguese = document.querySelector('#portuguese')
const spanish = document.querySelector('#spanish')
const german = document.querySelector('#german')
const italian = document.querySelector('#italian')
const french = document.querySelector('#french')

const northAmerica = document.querySelectorAll('#NorthAmerica path')
const southAmerica = document.querySelectorAll('#SouthAmerica path')
const oceania = document.querySelectorAll('#Australia path')
const africa = document.querySelectorAll('#Africa path')
const europe = document.querySelectorAll('#Europe path')
const asia = document.querySelectorAll('#Asia path')

english.addEventListener('mouseover', ()=> {
	for(let i = 0; i < northAmerica.length; i++) {
		northAmerica[i].style.fill = 'white'
	}
	
	for(let i = 0; i < oceania.length; i++) {
		oceania[i].style.fill='white'
	}
	
	europe[1].style.fill = 'white'
	texto.innerHTML = 'We cover North America, UK, and Oceania'
})

english.addEventListener('mouseout', ()=> {
	for(let i = 0; i < northAmerica.length; i++) {
		northAmerica[i].style.fill = 'blue'
	}
	
	for(let i = 0; i < oceania.length; i++) {
		oceania[i].style.fill='blue'
	}
	
	europe[1].style.fill = 'blue'
	texto.innerHTML = 'Our commitment to quality and accuracy is a key reason for choosing language combinations where we feel we can guarantee a highly professional service. '
})

portuguese.addEventListener('mouseover', ()=> {
	for(let i = 0; i < southAmerica.length; i++) {
		southAmerica[i].style.fill = 'white'
	}
	
	europe[0].style.fill = 'white'
	texto.innerHTML = 'We cover South America and Europe'
})

portuguese.addEventListener('mouseout', ()=> {
	for(let i = 0; i < southAmerica.length; i++) {
		southAmerica[i].style.fill = 'blue'
	}
	
	europe[0].style.fill = 'blue'
	texto.innerHTML = 'Our commitment to quality and accuracy is a key reason for choosing language combinations where we feel we can guarantee a highly professional service. '
})

spanish.addEventListener('mouseover', ()=> {
	for(let i = 0; i < southAmerica.length; i++) {
		southAmerica[i].style.fill = 'white'
	}
	
	europe[0].style.fill = 'white'
	texto.innerHTML = 'We cover South America and Europe'
})

spanish.addEventListener('mouseout', ()=> {
	for(let i = 0; i < southAmerica.length; i++) {
		southAmerica[i].style.fill = 'blue'
	}
	
	europe[0].style.fill = 'blue'
	texto.innerHTML = 'Our commitment to quality and accuracy is a key reason for choosing language combinations where we feel we can guarantee a highly professional service. '
})

italian.addEventListener('mouseover', ()=> {
	europe[0].style.fill = 'white'
	texto.innerHTML = 'We cover Europe'
})

italian.addEventListener('mouseout', ()=> {
	europe[0].style.fill = 'blue'
	texto.innerHTML = 'Our commitment to quality and accuracy is a key reason for choosing language combinations where we feel we can guarantee a highly professional service. '
})

french.addEventListener('mouseover', ()=> {
	europe[0].style.fill = 'white'
	texto.innerHTML = 'We cover Europe'
})

french.addEventListener('mouseout', ()=> {
	europe[0].style.fill = 'blue'
	texto.innerHTML = 'Our commitment to quality and accuracy is a key reason for choosing language combinations where we feel we can guarantee a highly professional service. '
})

german.addEventListener('mouseover', ()=> {
	europe[0].style.fill = 'white'
	texto.innerHTML = 'We cover Europe'
})

german.addEventListener('mouseout', ()=> {
	europe[0].style.fill = 'blue'
	texto.innerHTML = 'Our commitment to quality and accuracy is a key reason for choosing language combinations where we feel we can guarantee a highly professional service. '
})

