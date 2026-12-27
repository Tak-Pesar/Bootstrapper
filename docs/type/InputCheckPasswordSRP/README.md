[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputCheckPasswordSRP

# InputCheckPasswordSRP

Constructors for checking the validity of a 2FA SRP password

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputCheckPasswordSRP/](https://tl.liveproto.dev/type/InputCheckPasswordSRP/)
* Telegram docs : [core.telegram.org/type/InputCheckPasswordSRP](https://core.telegram.org/type/InputCheckPasswordSRP)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputCheckPasswordEmpty`](../../constructor/inputCheckPasswordEmpty/README.md) | `#9880f658` | There is no password |
| [`inputCheckPasswordSRP`](../../constructor/inputCheckPasswordSRP/README.md) | `#d27ff082` | Constructor for checking the validity of a 2FA SRP password (see SRP) |

## Signature

```tl
inputCheckPasswordEmpty#9880f658 = InputCheckPasswordSRP;
inputCheckPasswordSRP#d27ff082 srp_id:long A:bytes M1:bytes = InputCheckPasswordSRP;
```

## Used by

### Accepted by 11

[`account.deleteAccount`](../../method/account.deleteAccount/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`auth.checkPassword`](../../method/auth.checkPassword/README.md) , [`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`payments.getStarsRevenueWithdrawalUrl`](../../method/payments.getStarsRevenueWithdrawalUrl/README.md) , [`wallet.disableBackup`](../../method/wallet.disableBackup/README.md) , [`wallet.exportSecretPhrase`](../../method/wallet.exportSecretPhrase/README.md) , [`wallet.replaceWallet`](../../method/wallet.replaceWallet/README.md)

## Layer history

* [Layer 84](../../layer/84/README.md) : Added
