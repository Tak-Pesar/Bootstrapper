[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / OnrampSession

# OnrampSession

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/OnrampSession/](https://tl.liveproto.dev/type/OnrampSession/)
* Telegram docs : [core.telegram.org/type/OnrampSession](https://core.telegram.org/type/OnrampSession)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`onrampSession`](../../constructor/onrampSession/README.md) | `#d1e42e24` |  |

## Signature

```tl
onrampSession#d1e42e24 provider:string session_id:string url:string expires_date:int = OnrampSession;
```

## Used by

### Returned by 1

[`payments.createOnrampSession`](../../method/payments.createOnrampSession/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
