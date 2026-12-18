//! The fields a mobile money payment needs, and checks for them, with the same answers as the PHP
//! and Go packages.

mod answer;

pub use answer::{Answer, Characters, Field, Journey, Kind, Lookup, PaymentOption, Reason, Scope, Source, Warning};
