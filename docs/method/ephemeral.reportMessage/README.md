[Overview](../../README.md) / [Methods](../../methods.md) / [ephemeral](../../methods.md#ephemeral) / reportMessage

# ephemeral.reportMessage

```tl
ephemeral.reportMessage#8704f2bf peer:InputPeer id:int option:bytes message:string = ReportResult;
```

* ID : `#8704f2bf`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/ephemeral.reportMessage/](https://tl.liveproto.dev/method/ephemeral.reportMessage/)
* Telegram docs : [core.telegram.org/method/ephemeral.reportMessage](https://core.telegram.org/method/ephemeral.reportMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `id` | `int` | Required |  |
| `option` | `bytes` | Required |  |
| `message` | `string` | Required |  |

## Result

[`ReportResult`](../../type/ReportResult/README.md)

Constructors that can be returned : [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`reportResultAddComment`](../../constructor/reportResultAddComment/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md)

## Related

[`ephemeral.deleteMessage`](../../method/ephemeral.deleteMessage/README.md) , [`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`ephemeral.deleteWelcomeMessage`](../../method/ephemeral.deleteWelcomeMessage/README.md) , [`ephemeral.getWelcomeMessages`](../../method/ephemeral.getWelcomeMessages/README.md) , [`ephemeral.deleteAllWelcomeMessages`](../../method/ephemeral.deleteAllWelcomeMessages/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
