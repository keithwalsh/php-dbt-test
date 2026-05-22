select
    customer_id,
    customer_name,
    country_code
from {!! source('raw', 'customers') !!}
where isnull(deleted, 0) = 0
