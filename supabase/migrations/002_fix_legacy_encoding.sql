-- Run ONCE in the Supabase SQL Editor if you already imported the first version of the legacy data.
-- Safe to re-run (text that is already correct is left unchanged).
--
-- Problem: the old PHP system stored UTF-8 text in latin1 tables, so names such as "Niño" were saved as
-- "NiÃ±o". The first import copied that garbled text as-is. This repairs it in place.
-- Text typed in the new app is not affected (it is already correct UTF-8).

create or replace function public.fix_mojibake(t text) returns text
language plpgsql immutable as $fn$
declare
  -- Windows-1252 characters in the 0x80-0x9F range -> their byte value
  m constant jsonb := '{"8364":128,"8218":130,"402":131,"8222":132,"8230":133,"8224":134,"8225":135,"710":136,"8240":137,"352":138,"8249":139,"338":140,"381":142,"8216":145,"8217":146,"8220":147,"8221":148,"8226":149,"8211":150,"8212":151,"732":152,"8482":153,"353":154,"8250":155,"339":156,"382":158,"376":159}';
  res text := '';
  i int := 1;
  n int;
  c int;
  need int;
  k int;
  cc int;
  bv int;
  b bytea;
  ok boolean;
begin
  if t is null or t !~ '[Â-ô]' then
    return t;
  end if;
  n := char_length(t);
  while i <= n loop
    c := ascii(substr(t, i, 1));
    need := case when c between 194 and 223 then 1 when c between 224 and 239 then 2 when c between 240 and 244 then 3 else 0 end;
    ok := need > 0 and i + need <= n;
    if ok then
      b := decode(lpad(to_hex(c), 2, '0'), 'hex');
      for k in 1..need loop
        cc := ascii(substr(t, i + k, 1));
        if cc between 128 and 191 then
          bv := cc;
        elsif m ? cc::text then
          bv := (m ->> cc::text)::int;
        else
          ok := false;
          exit;
        end if;
        b := b || decode(lpad(to_hex(bv), 2, '0'), 'hex');
      end loop;
    end if;
    if ok then
      begin
        res := res || convert_from(b, 'UTF8');
        i := i + need + 1;
        continue;
      exception when others then
        null; -- not valid UTF-8: keep the original character
      end;
    end if;
    res := res || substr(t, i, 1);
    i := i + 1;
  end loop;
  return res;
end
$fn$;

-- Some text was garbled twice, so apply it twice.
create or replace function public.fix_mojibake2(t text) returns text language sql immutable as
$$ select public.fix_mojibake(public.fix_mojibake(t)) $$;

update public.incoming_documents set
  subject = fix_mojibake2(subject), origin = fix_mojibake2(origin), received_by = fix_mojibake2(received_by),
  addressee = fix_mojibake2(addressee), remarks = fix_mojibake2(remarks), action_class = fix_mojibake2(action_class),
  location = fix_mojibake2(location), action_taken = fix_mojibake2(action_taken)
where concat_ws('', subject, origin, received_by, addressee, remarks, action_class, location, action_taken) ~ '[Â-ô]';

update public.outgoing_documents set
  subject = fix_mojibake2(subject), recipient = fix_mojibake2(recipient),
  action_taken = fix_mojibake2(action_taken), filed_location = fix_mojibake2(filed_location)
where concat_ws('', subject, recipient, action_taken, filed_location) ~ '[Â-ô]';

update public.users set
  first_name = fix_mojibake2(first_name), middle_name = fix_mojibake2(middle_name), last_name = fix_mojibake2(last_name),
  job_position = fix_mojibake2(job_position), designation = fix_mojibake2(designation), unit = fix_mojibake2(unit)
where concat_ws('', first_name, middle_name, last_name, job_position, designation, unit) ~ '[Â-ô]';

drop function public.fix_mojibake2(text);
drop function public.fix_mojibake(text);
