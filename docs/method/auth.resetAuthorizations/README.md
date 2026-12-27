[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / resetAuthorizations

# auth.resetAuthorizations

Terminates all user's authorized sessions except for the current one

```tl
auth.resetAuthorizations#9fab0d1a = Bool;
```

* ID : `#9fab0d1a`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.resetAuthorizations/](https://tl.liveproto.dev/method/auth.resetAuthorizations/)
* Telegram docs : [core.telegram.org/method/auth.resetAuthorizations](https://core.telegram.org/method/auth.resetAuthorizations)

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `FRESH_RESET_AUTHORISATION_FORBIDDEN` | You can't logout other sessions if less than 24 hours have passed since you logged on the current session |

## Related

[`auth.exportAuthorization`](../../method/auth.exportAuthorization/README.md) , [`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`auth.importBotAuthorization`](../../method/auth.importBotAuthorization/README.md) , [`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md) , [`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
