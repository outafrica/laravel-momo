//! What options and checks answer. The same in PHP, Rust and Go: see docs/answers.md.

use serde::{Deserialize, Serialize};

/// Declares a code enum and `ALL`, its values in the order of e2e/codes.json.
macro_rules! codes {
    ($(#[$doc:meta])* $name:ident { $($(#[$vdoc:meta])* $variant:ident),+ $(,)? }) => {
        $(#[$doc])*
        #[derive(Clone, Copy, Debug, PartialEq, Eq, Hash, Serialize, Deserialize)]
        #[serde(rename_all = "snake_case")]
        pub enum $name {
            $($(#[$vdoc])* $variant),+
        }

        impl $name {
            /// Every value, in the order of e2e/codes.json.
            pub const ALL: &[$name] = &[$($name::$variant),+];
        }
    };
}

codes! {
    /// What the payment is for. The app's screen decides it.
    Journey {
        /// Money sent to a person's wallet.
        SendMoney,
        /// A payment to a business number and an account at that business.
        PayBill,
        /// A payment to a till number.
        BuyGoods,
        /// A payment to a business's own wallet, reached by its phone number.
        PayBusinessPhone,
        /// A prompt on the wallet holder's phone to pay.
        TopUp,
    }
}

codes! {
    /// Whether an option's currency is the country's own, or a foreign one a wallet there holds.
    Scope { Domestic, International }
}

codes! {
    /// What a field holds.
    Kind {
        Phone,
        /// A mobile number that may end with one more digit, the account's check digit.
        PhoneCheckDigit,
        /// A mobile number or an email address, whichever the account is under.
        PhoneOrEmail,
        BusinessNumber,
        TillNumber,
        AccountReference,
        Name,
        Reason,
    }
}

codes! {
    /// Which characters a field allows.
    Characters { Digits, LettersDigits, Any }
}

codes! {
    /// A check the provider offers for a journey. Laravel Momo never calls it.
    Lookup {
        /// The provider can show the account holder's name before paying.
        NameCheck,
    }
}

codes! {
    /// Why a value isn't valid, or can't become valid.
    Reason {
        Empty,
        BadCharacters,
        BadLength,
        BadFormat,
        BadCheckDigits,
        /// Not a mobile number of the country.
        InvalidNumber,
    }
}

codes! {
    /// Something to tell the user without stopping them.
    Warning {
        /// The phone number was first given to another telco than the service's. People keep their
        /// number when they move network, so it may still be right.
        OtherTelco,
        /// The number has a mobile number's length, but its range isn't in Google's phone data yet.
        UnknownPrefix,
    }
}

/// Where an entry comes from, and the day it was last checked against it (YYYY-MM-DD).
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct Source {
    pub name: String,
    pub url: String,
    pub date: String,
}

/// One thing the user types for an option. `None` for a length means no limit.
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct Field {
    pub name: String,
    pub kind: Kind,
    pub required: bool,
    pub label: String,
    pub min_length: Option<usize>,
    pub max_length: Option<usize>,
    pub characters: Characters,
}

/// A mobile money option that can receive a payment.
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct PaymentOption {
    pub service: String,
    pub service_name: String,
    pub provider: String,
    pub country: String,
    pub currency: String,
    pub scope: Scope,
    pub journey: Journey,
    pub label: String,
    pub fields: Vec<Field>,
    pub lookups: Vec<Lookup>,
    pub source: Source,
}

/// What a check says about a value.
#[derive(Clone, Debug, PartialEq, Eq, Serialize)]
pub struct Answer {
    pub service: String,
    pub journey: Journey,
    pub field: String,
    pub valid: bool,
    pub complete: bool,
    pub can_complete: bool,
    pub formatted: String,
    pub source: Source,
    pub reason: Option<Reason>,
    pub warnings: Vec<Warning>,
}
