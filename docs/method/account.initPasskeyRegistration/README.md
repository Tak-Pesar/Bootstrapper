[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / initPasskeyRegistration

# account.initPasskeyRegistration

Initialize passkey registration for the current account, see here for more info on the full flow

```tl
account.initPasskeyRegistration#429547e8 = account.PasskeyRegistrationOptions;
```

* ID : `#429547e8`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.initPasskeyRegistration/](https://tl.liveproto.dev/method/account.initPasskeyRegistration/)
* Telegram docs : [core.telegram.org/method/account.initPasskeyRegistration](https://core.telegram.org/method/account.initPasskeyRegistration)

## Result

[`account.PasskeyRegistrationOptions`](../../type/account.PasskeyRegistrationOptions/README.md)

Constructors that can be returned : [`account.passkeyRegistrationOptions`](../../constructor/account.passkeyRegistrationOptions/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `ACCESS_DENIED` | The account was deactivated, or is a bot/service account |
| 406 | `FRESH_RESET_AUTHORISATION_FORBIDDEN` | You can't logout other sessions if less than 24 hours have passed since you logged on the current session |

## Related

[`account.deletePasskey`](../../method/account.deletePasskey/README.md) , [`account.getPasskeys`](../../method/account.getPasskeys/README.md) , [`account.registerPasskey`](../../method/account.registerPasskey/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
