[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / initTakeoutSession

# account.initTakeoutSession

Initialize a takeout session, see here for more info

```tl
account.initTakeoutSession#8ef3eab0 flags:# contacts:flags.0?true message_users:flags.1?true message_chats:flags.2?true message_megagroups:flags.3?true message_channels:flags.4?true files:flags.5?true file_max_size:flags.5?long = account.Takeout;
```

* ID : `#8ef3eab0`
* Schema : API , Layer 233
* Added : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.initTakeoutSession/](https://tl.liveproto.dev/method/account.initTakeoutSession/)
* Telegram docs : [core.telegram.org/method/account.initTakeoutSession](https://core.telegram.org/method/account.initTakeoutSession)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `contacts` | `true` | Flag `flags.0` | Whether to export contacts |
| `message_users` | `true` | Flag `flags.1` | Whether to export messages in private chats |
| `message_chats` | `true` | Flag `flags.2` | Whether to export messages in basic groups |
| `message_megagroups` | `true` | Flag `flags.3` | Whether to export messages in supergroups |
| `message_channels` | `true` | Flag `flags.4` | Whether to export messages in channels |
| `files` | `true` | Flag `flags.5` | Whether to export files |
| `file_max_size` | `long` | Optional `flags.5` | Maximum size of files to export |

## Result

[`account.Takeout`](../../type/account.Takeout/README.md)

Constructors that can be returned : [`account.takeout`](../../constructor/account.takeout/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 420 | `TAKEOUT_INIT_DELAY_%d` | Sorry, for security reasons, you will be able to begin downloading your data in %d seconds. We have notified all your devices about the export request to make sure it's authorized and to give you time to react if it's not |

## Related

[`account.finishTakeoutSession`](../../method/account.finishTakeoutSession/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 81](../../layer/81/README.md) : Added
