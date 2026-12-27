[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / updateStarRefProgram

# bots.updateStarRefProgram

Create, edit or delete the affiliate program of a bot we own

```tl
bots.updateStarRefProgram#778b5ab3 flags:# bot:InputUser commission_permille:int duration_months:flags.0?int = StarRefProgram;
```

* ID : `#778b5ab3`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.updateStarRefProgram/](https://tl.liveproto.dev/method/bots.updateStarRefProgram/)
* Telegram docs : [core.telegram.org/method/bots.updateStarRefProgram](https://core.telegram.org/method/bots.updateStarRefProgram)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot |
| `commission_permille` | `int` | Required | The permille commission rate: it indicates the share of Telegram Stars received by affiliates for every transaction made by users they referred inside of the bot. The minimum and maximum values for this parameter are contained in the starref\_min\_commission\_permille and starref\_max\_commission\_permille client configuration parameters. Can be 0 to terminate the affiliate program. Both the duration and the commission may only be raised after creation of the program: to lower them, the program must first be terminated and a new one created |
| `duration_months` | `int` | Optional `flags.0` | Indicates the duration of the affiliate program; if not set, there is no expiration date |

## Result

[`StarRefProgram`](../../type/StarRefProgram/README.md)

Constructors that can be returned : [`starRefProgram`](../../constructor/starRefProgram/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `STARREF_AWAITING_END` | The previous referral program was terminated less than 24 hours ago: further changes can be made after the date specified in [userFull](../../constructor/userFull/README.md).starref\_program.end\_date |
| 400 | `STARREF_PERMILLE_INVALID` | The specified commission\_permille is invalid: the minimum and maximum values for this parameter are contained in the starref\_min\_commission\_permille and starref\_max\_commission\_permille client configuration parameters |
| 400 | `STARREF_PERMILLE_TOO_LOW` | The specified commission\_permille is too low: the minimum and maximum values for this parameter are contained in the starref\_min\_commission\_permille and starref\_max\_commission\_permille client configuration parameters |

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
