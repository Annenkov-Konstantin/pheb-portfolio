// Модуль lib


let clock;

function ButtonStart()
{
	//Конечная дата таймера
	//let timerDate = new Date("2020-10-29 05:02:12 pm"); 
	
	// Текущая дата
	//let currentDate = new Date(); 
	
	// Получаем разницу
	//let diff = timerDate.getTime() - currentDate.getTime();
	
	// Устанавливаем нужное время в секундах
	//clock.setTime(diff/1000); 
	
	// Запускаем отсчет
    clock.start(); 				
}


export function InitFlipClock()
{  
	clock = $('.clock').FlipClock(
	{
		clockFace: 'DailyCounter', 	//Вид счетчика с количеством дней
		autoStart: false,			//Автостарт выключен
		countdown: true , 			//Отсчет назад
		language:'ru-ru',			//Русский язык
		callbacks: 
		{
			stop: function() 
			{
				$('.message').html(Message());
			},
		}
    });
    clock.setTime(5);

	$("#buttonstart").click(ButtonStart);
}

function Message()
{
	let dialog = new Messi(
    ' ',
    {
        title: 'Акция закончена.',
        animate: { open: 'rubberBand', close: 'wobble' },
        buttons: [ {id: 0, label: 'Закрыть', val: 'X'} ]
    }
);
}

export function InitButton()
{ 
	$("#button1").click(Button1);
	$("#button2").click(Button2);
	$("#button3").click(Button3);
	$("#button4").click(Button4);
}

function Button1()
{
	let dialog = new Messi('Простое сообщение');	
}

function Button2()
{
	let dialog = new Messi(
    'Сообщение с анимацией',
    {
        title: 'Эффект слева-направо.',
        animate: { open: 'bounceInLeft', close: 'bounceOutRight' },
        buttons: [ {id: 0, label: 'Закрыть', val: 'X'} ]
    }
);
}

function Button3()
{
	let dialog = new Messi(
    'Сообщение с анимацией',
    {
        title: 'Поворот.',
        animate: { open: 'flip', close: 'shake' },
        buttons: [ {id: 0, label: 'Закрыть', val: 'X'} ]
    }
);
}

function Button4()
{
	let dialog = new Messi(
    'Сообщение с анимацией',
    {
        title: 'Увеличение.',
        animate: { open: 'zoomIn', close: 'zoomOut' },
        buttons: [ {id: 0, label: 'Закрыть', val: 'X'} ]
    }
);
}

