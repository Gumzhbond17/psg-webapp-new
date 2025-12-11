/**
 * Number to Word Converter
 * Supports English and Lao languages with currency formatting
 * Based on SQL implementation
 */

class NumberToWord {
    constructor() {
        // English digit words
        this.englishOnes = {
            0: "",
            1: "One",
            2: "Two",
            3: "Three",
            4: "Four",
            5: "Five",
            6: "Six",
            7: "Seven",
            8: "Eight",
            9: "Nine",
        };

        // English teens (10-19)
        this.englishTeens = {
            10: "Ten",
            11: "Eleven",
            12: "Twelve",
            13: "Thirteen",
            14: "Fourteen",
            15: "Fifteen",
            16: "Sixteen",
            17: "Seventeen",
            18: "Eighteen",
            19: "Nineteen",
        };

        // English tens
        this.englishTens = {
            2: "Twenty",
            3: "Thirty",
            4: "Forty",
            5: "Fifty",
            6: "Sixty",
            7: "Seventy",
            8: "Eighty",
            9: "Ninety",
        };

        // English scale words (position-based)
        this.englishScale = {
            1: "",
            2: " Thousand ",
            3: " Million ",
            4: " Billion ",
            5: " Trillion ",
            6: " Quadrillion ",
            7: " Quintillion ",
            8: " Sextillion ",
            9: " Septillion ",
            10: " Octillion ",
            11: " Nonillion ",
            12: " Decillion ",
            13: " Undecillion ",
        };

        // Lao digit words
        this.laoOnes = {
            0: "",
            1: "ໜື່ງ",
            2: "ສອງ",
            3: "ສາມ",
            4: "ສີ່",
            5: "ຫ້າ",
            6: "ຫົກ",
            7: "ເຈັດ",
            8: "ແປດ",
            9: "ເກົ້າ",
        };

        // Currency mappings
        this.currencies = {
            USD: {
                en: { integer: "Dollar", decimal: "Cent" },
                la: { integer: "ໂດລາ", decimal: "ເຊັນ" },
            },
            THB: {
                en: { integer: "Bath", decimal: "Stang" },
                la: { integer: "ບາດ", decimal: "ສະຕາງ" },
            },
            EUR: {
                en: { integer: "Euro", decimal: "Cent" },
                la: { integer: "ເອີໂຣ", decimal: "ເຊັນ" },
            },
            LAK: {
                en: { integer: "Kip", decimal: "Att" },
                la: { integer: "ກີບ", decimal: "ອັດ" },
            },
        };
    }

    // ============ English Conversion Methods ============

    /**
     * Convert 1 digit to English word
     */
    oneDigitEn(num) {
        const n = parseInt(num, 10);
        return this.englishOnes[n] || "";
    }

    /**
     * Convert 2 digits to English word
     */
    twoDigitEn(num) {
        const padded = String(num).padStart(2, "0");
        const firstDigit = parseInt(padded[0], 10);
        const secondDigit = parseInt(padded[1], 10);
        const fullNum = parseInt(padded, 10);

        // Handle teens (10-19)
        if (firstDigit === 1) {
            return this.englishTeens[fullNum] || "";
        }

        // Handle 20-99
        let result = "";
        if (firstDigit >= 2) {
            result = this.englishTens[firstDigit] || "";
            if (secondDigit > 0) {
                result += " " + this.oneDigitEn(secondDigit);
            }
        } else {
            // First digit is 0
            result = this.oneDigitEn(secondDigit);
        }

        return result;
    }

    /**
     * Convert 3 digits to English word
     */
    threeDigitEn(num) {
        const n = parseInt(num, 10);
        if (n === 0) return "";

        const padded = String(n).padStart(3, "0");
        const hundreds = parseInt(padded[0], 10);
        const tens = parseInt(padded[1], 10);
        const ones = parseInt(padded[2], 10);

        let result = "";

        // Handle hundreds
        if (hundreds > 0) {
            result = this.oneDigitEn(hundreds) + " Hundred ";
        }

        // Handle tens and ones
        if (tens > 0) {
            result += this.twoDigitEn(padded.substring(1));
        } else if (ones > 0) {
            result += this.oneDigitEn(ones);
        }

        return result;
    }

    /**
     * Convert number to English words
     */
    convertToEnglish(num, currency = null) {
        const absNum = Math.abs(parseFloat(num));
        const integerPart = Math.floor(absNum);
        const decimalPart = Math.round((absNum - integerPart) * 100);

        // Check for max digits
        if (String(integerPart).length > 15) {
            return "Cannot convert number more than 15 digits";
        }

        let integerWord = "";
        let remaining = integerPart;
        let position = 1;

        // Process integer part in groups of 3 digits
        while (remaining > 0) {
            const chunk = remaining % 1000;
            const chunkWord = this.threeDigitEn(chunk);

            if (chunkWord !== "") {
                integerWord =
                    chunkWord +
                    (this.englishScale[position] || "") +
                    integerWord;
            }

            remaining = Math.floor(remaining / 1000);
            position++;
        }

        // Handle zero
        if (integerPart === 0) {
            integerWord = "Zero";
        }

        let result = integerWord.trim();

        // Add currency and decimal handling
        if (currency) {
            const currencyInfo = this.currencies[currency];
            if (currencyInfo) {
                const plural = integerPart > 1 ? "s" : "";
                if (decimalPart > 0) {
                    result += ` ${currencyInfo.en.integer}${plural} AND ${decimalPart}/100`;
                } else {
                    result += ` ${currencyInfo.en.integer}${plural} ONLY`;
                }
            }
        } else if (decimalPart > 0) {
            result += ` AND ${decimalPart}/100`;
        }

        // Clean up extra spaces and convert to uppercase
        return result.replace(/\s+/g, " ").trim().toUpperCase();
    }

    // ============ Lao Conversion Methods ============

    /**
     * Convert 1 digit to Lao word
     */
    oneDigitLa(num) {
        const n = parseInt(num, 10);
        return this.laoOnes[n] || "";
    }

    /**
     * Convert 2 digits to Lao word
     */
    twoDigitLa(num) {
        const str = String(num);

        if (str.length === 1) {
            return this.oneDigitLa(num);
        }

        const firstDigit = parseInt(str[0], 10);
        const secondDigit = parseInt(str[1], 10);

        // First digit is 0
        if (firstDigit === 0) {
            return this.oneDigitLa(secondDigit);
        }

        // First digit is 1 (ສິບ = ten)
        if (firstDigit === 1) {
            if (secondDigit === 0) return "ສິບ";
            if (secondDigit === 1) return "ສິບເອັດ";
            return "ສິບ" + this.oneDigitLa(secondDigit);
        }

        // First digit is 2 (ຊາວ = twenty)
        if (firstDigit === 2) {
            if (secondDigit === 0) return "ຊາວ";
            if (secondDigit === 1) return "ຊາວເອັດ";
            return "ຊາວ" + this.oneDigitLa(secondDigit);
        }

        // First digit is 3-9
        let result = this.oneDigitLa(firstDigit) + "ສິບ";
        if (secondDigit === 1) {
            result += "ເອັດ";
        } else if (secondDigit > 0) {
            result += this.oneDigitLa(secondDigit);
        }

        return result;
    }

    /**
     * Convert 3 digits to Lao word
     */
    threeDigitLa(num) {
        const str = String(num).padStart(3, "0");
        const firstDigit = parseInt(str[0], 10);
        const lastTwo = str.substring(1);

        if (firstDigit === 0) {
            return this.twoDigitLa(lastTwo);
        }

        let result = "";
        const hundredWord = this.oneDigitLa(firstDigit);
        if (hundredWord !== "") {
            result = hundredWord + "ຮ້ອຍ";
        }
        result += this.twoDigitLa(lastTwo);

        return result;
    }

    /**
     * Convert large numbers to Lao words (up to 15 digits)
     * Lao uses different groupings:
     * - ຮ້ອຍ (hundred) = 100
     * - ພັນ (thousand) = 1,000
     * - ແສນ (hundred thousand) = 100,000
     * - ລ້ານ (million) = 1,000,000
     * - ຕື້ (billion) = 1,000,000,000
     * - ໂກດ (trillion) = 1,000,000,000,000
     */
    amountingLa(num) {
        const padded = String(num).padStart(15, "0");

        let result = "";

        // Positions 1-3: ໂກດ (trillion - positions 1-3 of 15-digit number)
        const kode = this.threeDigitLa(padded.substring(0, 3));
        if (kode !== "") {
            result += kode + "ໂກດ";
        }

        // Positions 4-6: ຕື້ (billion)
        const tue = this.threeDigitLa(padded.substring(3, 6));
        if (tue !== "") {
            result += tue + "ຕື້";
        }

        // Positions 7-9: ລ້ານ (million)
        const lan = this.threeDigitLa(padded.substring(6, 9));
        if (lan !== "") {
            result += lan + "ລ້ານ";
        }

        // Position 10: ແສນ (hundred thousand)
        const saen = this.oneDigitLa(padded[9]);
        if (saen !== "") {
            result += saen + "ແສນ";
        }

        // Positions 11-12: ພັນ (thousand)
        const phan = this.twoDigitLa(padded.substring(10, 12));
        if (phan !== "") {
            result += phan + "ພັນ";
        }

        // Positions 13-15: units (hundreds, tens, ones)
        const units = this.threeDigitLa(padded.substring(12, 15));
        result += units;

        return result;
    }

    /**
     * Convert number to Lao words
     */
    convertToLao(num, currency = null) {
        const absNum = Math.abs(parseFloat(num));
        const integerPart = Math.floor(absNum);
        const decimalPart = Math.round((absNum - integerPart) * 100);

        // Check for max digits
        if (String(integerPart).length > 15) {
            return "ບໍ່ສາມາດອ່ານເປັນຕົວໜັງສືເມື່ອຕົວເລກຫຼາຍກວ່າ 15 ຕົວເລກ";
        }

        let result = "";
        const len = String(integerPart).length;

        if (integerPart > 0) {
            if (len === 1) {
                result = this.oneDigitLa(integerPart);
            } else if (len === 2) {
                result = this.twoDigitLa(integerPart);
            } else if (len === 3) {
                result = this.threeDigitLa(integerPart);
            } else if (len >= 4 && len <= 15) {
                result = this.amountingLa(integerPart);
            }
        } else {
            result = "ສູນ";
        }

        // Add currency and decimal handling
        if (currency) {
            const currencyInfo = this.currencies[currency];
            if (currencyInfo) {
                if (decimalPart > 0) {
                    result +=
                        currencyInfo.la.integer +
                        " ແລະ " +
                        decimalPart +
                        "/100";
                } else {
                    result += currencyInfo.la.integer;
                }
            }
        } else if (decimalPart > 0) {
            result += " ແລະ " + decimalPart + "/100";
        }

        return result;
    }

    // ============ Main Conversion Method ============

    /**
     * Convert number to words
     * @param {number|string} num - The number to convert
     * @param {string} language - 'EN' for English, 'LA' for Lao
     * @param {string} currency - Optional currency code (USD, THB, EUR, LAK)
     * @returns {string} The number in words
     */
    convert(num, language = "EN", currency = null) {
        if (language.toUpperCase() === "EN") {
            return this.convertToEnglish(num, currency);
        } else {
            return this.convertToLao(num, currency);
        }
    }
}

// ============ Convenience Functions ============

/**
 * Convert number to English words
 */
export function num2wordEn(num, currency = null) {
    const converter = new NumberToWord();
    return converter.convertToEnglish(num, currency);
}

/**
 * Convert number to Lao words
 */
export function num2wordLa(num, currency = null) {
    const converter = new NumberToWord();
    return converter.convertToLao(num, currency);
}

/**
 * Convert number to words (main function)
 */
export function num2words(num, currency = null, language = "EN") {
    const converter = new NumberToWord();
    return converter.convert(num, language, currency);
}

// ============ Export for different environments ============

// CommonJS (Node.js)
if (typeof module !== "undefined" && module.exports) {
    module.exports = {
        NumberToWord,
        num2wordEn,
        num2wordLa,
        num2words,
    };
}

// ES Modules
if (typeof window !== "undefined") {
    window.NumberToWord = NumberToWord;
    window.num2wordEn = num2wordEn;
    window.num2wordLa = num2wordLa;
    window.num2words = num2words;
}

export default {
    num2words,
    num2wordLa,
    num2wordEn,
};

// ============ Usage Examples ============
/*
// Create instance
const converter = new NumberToWord();

// English examples
console.log(converter.convert(123, 'EN'));                    // "ONE HUNDRED TWENTY THREE"
console.log(converter.convert(1234567, 'EN'));                // "ONE MILLION TWO HUNDRED THIRTY FOUR THOUSAND FIVE HUNDRED SIXTY SEVEN"
console.log(converter.convert(100.50, 'EN', 'USD'));          // "ONE HUNDRED DOLLARS AND 50/100"
console.log(converter.convert(1000, 'EN', 'USD'));            // "ONE THOUSAND DOLLARS ONLY"

// Lao examples
console.log(converter.convert(123, 'LA'));                    // "ໜື່ງຮ້ອຍຊາວສາມ"
console.log(converter.convert(1000000, 'LA'));                // "ໜື່ງລ້ານ"
console.log(converter.convert(100.50, 'LA', 'LAK'));          // "ໜື່ງຮ້ອຍກີບ ແລະ 50/100"

// Using convenience functions
console.log(num2wordEn(500));                                 // "FIVE HUNDRED"
console.log(num2wordLa(500));                                 // "ຫ້າຮ້ອຍ"
console.log(num2words(1234.56, 'THB', 'EN'));                 // "ONE THOUSAND TWO HUNDRED THIRTY FOUR BATHS AND 56/100"
*/
