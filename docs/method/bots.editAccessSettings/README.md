[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / editAccessSettings

# bots.editAccessSettings

Edit the access restriction settings of a managed bot; can only be called by the manager bot

```tl
bots.editAccessSettings#31813cd8 flags:# restricted:flags.0?true bot:InputUser add_users:flags.1?Vector<InputUser> = Bool;
```

* ID : `#31813cd8`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.editAccessSettings/](https://tl.liveproto.dev/method/bots.editAccessSettings/)
* Telegram docs : [core.telegram.org/method/bots.editAccessSettings](https://core.telegram.org/method/bots.editAccessSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `restricted` | `true` | Flag `flags.0` | If set, restricts access to the managed bot to only the owner and the users in add\_users |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The managed bot whose access settings to edit |
| `add_users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Optional `flags.1` | Additional users (max 10, excluding the owner) allowed to access the managed bot when restricted is set |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.getAccessSettings`](../../method/bots.getAccessSettings/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
