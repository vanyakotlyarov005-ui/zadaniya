function alphabeticalOrder(str) {
    return str.split('').sort().join('');
}
function findPerfectNumber(arr) {
    function isPerfect(n) {
        if (n <= 1) return false;
        let sum = 0;
        for (let i = 1; i <= n / 2; i++) {
            if (n % i === 0) {
                sum += i;
            }
        }
        return sum === n;
    }

    for (let num of arr) {
        if (isPerfect(num)) {
            return num;
        }
    }
    return null; // если идеальных чисел нет
}
function mostFrequentWord(text) {
    if (text.length > 1000) {
        throw new Error('Текст должен содержать не более 1000 символов');
    }

    // Удаляем пунктуацию и приводим к нижнему регистру
    const words = text.toLowerCase().match(/\b[a-zа-яё]+\b/g);

    if (!words || words.length === 0) {
        return null;
    }

    const freq = {};
    let maxCount = 0;
    let mostFrequent = '';

    for (let word of words) {
        freq[word] = (freq[word] || 0) + 1;
        if (freq[word] > maxCount) {
            maxCount = freq[word];
            mostFrequent = word;
        }
    }

    return mostFrequent;
}
