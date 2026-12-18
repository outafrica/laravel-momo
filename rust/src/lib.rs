//! The fields a mobile money payment needs, and checks for them, with the same answers as the PHP
//! and Go packages.

mod answer;
mod momo;

pub use answer::{Answer, Characters, Field, Journey, Kind, Lookup, PaymentOption, Reason, Scope, Source, Warning};
pub use momo::{Error, StaleEntry, check, countries, options, stale};

#[cfg(test)]
mod tests {
    #[test]
    fn every_data_file_is_compiled_in() {
        let dir = concat!(env!("CARGO_MANIFEST_DIR"), "/data");
        let files = std::fs::read_dir(dir)
            .unwrap()
            .filter(|entry| entry.as_ref().unwrap().path().extension().is_some_and(|ext| ext == "json"))
            .count();
        assert_eq!(files, crate::momo::FILES.len(), "list every file of data/ in momo::FILES");
    }
}
