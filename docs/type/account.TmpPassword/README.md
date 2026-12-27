[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / TmpPassword

# account.TmpPassword

Temporary password

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.TmpPassword/](https://tl.liveproto.dev/type/account.TmpPassword/)
* Telegram docs : [core.telegram.org/type/account.TmpPassword](https://core.telegram.org/type/account.TmpPassword)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) | `#db64fd34` | Temporary payment password |

## Signature

```tl
account.tmpPassword#db64fd34 tmp_password:bytes valid_until:int = account.TmpPassword;
```

## Used by

### Returned by 1

[`account.getTmpPassword`](../../method/account.getTmpPassword/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
