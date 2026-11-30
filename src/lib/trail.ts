export interface TrailPerson {
  name: string;
  position: string;
}

/**
 * Ported verbatim from the original trailsheet.php, which hard-codes these lists
 * (it does not read tbl_users). Edit here when staff change.
 */
export const TRAIL_COLUMNS: {
  technical: TrailPerson[];
  finance: TrailPerson[];
  management: TrailPerson[];
} = {
  technical: [
    { name: 'Giovanni G. Ventura', position: '(Technical)' },
    { name: 'Jezh Christian T. Rivera', position: '(CACS)' },
    { name: 'Rosana B. Reyes', position: '(UTPRAS)' },
    { name: 'Analiza E. Jayona', position: '(MIS)' },
    { name: 'Others', position: '' },
  ],
  finance: [
    { name: 'Annette B. Acorda', position: '(Admin)' },
    { name: 'John Reighnell R. Buenaventura', position: '(Financial Analyst/Scholarship)' },
    { name: 'Rayza B. Magora', position: '(Supplies)' },
    { name: 'Mario G. Hertrudes', position: '(Driver)' },
    { name: 'Others', position: '' },
  ],
  management: [
    { name: 'Felicidad A. Badajos', position: 'PTC Administrator' },
    { name: 'Francisco Gringo Tagabi', position: 'API Administrator' },
    { name: 'Editha B. Mansion', position: 'LIT OIC-Administrator' },
    { name: 'Venancio T. Balisi', position: 'RTC Administrator' },
  ],
};
