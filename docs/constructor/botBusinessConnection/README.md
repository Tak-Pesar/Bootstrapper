[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botBusinessConnection

# botBusinessConnection

Contains info about a bot business connection

```tl
botBusinessConnection#8f34b2f5 flags:# disabled:flags.1?true connection_id:string user_id:long dc_id:int date:int rights:flags.2?BusinessBotRights = BotBusinessConnection;
```

* ID : `#8f34b2f5`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botBusinessConnection/](https://tl.liveproto.dev/constructor/botBusinessConnection/)
* Telegram docs : [core.telegram.org/constructor/botBusinessConnection](https://core.telegram.org/constructor/botBusinessConnection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `disabled` | `true` | Flag `flags.1` | Whether this business connection is currently disabled |
| `connection_id` | `string` | Required | Business connection ID, used to identify messages coming from the connection and to reply to them as specified here |
| `user_id` | `long` | Required | ID of the user that the bot is connected to via this connection |
| `dc_id` | `int` | Required | ID of the datacenter where to send queries wrapped in a [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) as specified here |
| `date` | `int` | Required | When was the connection created |
| `rights` | [`BusinessBotRights`](../../type/BusinessBotRights/README.md) | Optional `flags.2` | Business bot rights |

## Type

[`BotBusinessConnection`](../../type/BotBusinessConnection/README.md)

## Related

[`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md) , [`inputBusinessBotRecipients`](../../constructor/inputBusinessBotRecipients/README.md) , [`updateBotBusinessConnect`](../../constructor/updateBotBusinessConnect/README.md) , [`updateNewBotConnection`](../../constructor/updateNewBotConnection/README.md) , [`updateBotDeleteBusinessMessage`](../../constructor/updateBotDeleteBusinessMessage/README.md) , [`updateBotEditBusinessMessage`](../../constructor/updateBotEditBusinessMessage/README.md) , [`updateBotNewBusinessMessage`](../../constructor/updateBotNewBusinessMessage/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Added
