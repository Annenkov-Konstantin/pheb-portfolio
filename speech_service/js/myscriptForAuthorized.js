document.addEventListener('DOMContentLoaded', 
function() 
{
    const myTextareaForAuthorized = document.getElementById("myTextareaForAuthorized");
    const charCountForAuthorized = document.getElementById("charCountForAuthorized");
    const maxLengthForAuthorized = Number(quantity); // Приводим к числу
    let timeout = null;

    myTextareaForAuthorized.addEventListener("input", function() 
    {
        const currentLength = this.value.length;
        const remainingCharsForAuthorized = maxLengthForAuthorized - currentLength;

        // Мгновенное срабатывание ограничения на количество символов
        if (remainingCharsForAuthorized >= 0) 
        {
          charCountForAuthorized.textContent = `Осталось ${remainingCharsForAuthorized}`;
        } 
        else 
        {
            this.value = this.value.slice(0, maxLengthForAuthorized); // Обрезаем текст
            charCountForAuthorized.textContent = "Достигнут лимит символов";
        }

        // Очищаем предыдущий таймаут
        clearTimeout(timeout);
        // Устанавливаем новый таймаут для удаления лишних пробелов
        timeout = setTimeout(() => {
            this.value = this.value.replace(/\s+/g, ' ').trim();
            const updatedRemainingChars = maxLengthForAuthorized - this.value.length;
            charCountForAuthorized.textContent = `Осталось ${updatedRemainingChars}`;
        }, 500); // Устанавливаем задержку в 1 секунду
    });
});