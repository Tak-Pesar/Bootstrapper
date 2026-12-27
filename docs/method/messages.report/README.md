[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / report

# messages.report

Report a message in a chat for violation of telegram's Terms of Service

```tl
messages.report#fc78af9b peer:InputPeer id:Vector<int> option:bytes message:string = ReportResult;
```

* ID : `#fc78af9b`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.report/](https://tl.liveproto.dev/method/messages.report/)
* Telegram docs : [core.telegram.org/method/messages.report](https://core.telegram.org/method/messages.report)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `id` | `Vector<int>` | Required | IDs of messages to report |
| `option` | `bytes` | Required | Menu option, intially empty |
| `message` | `string` | Required | Comment for report moderation |

## Result

[`ReportResult`](../../type/ReportResult/README.md)

Constructors that can be returned : [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`reportResultAddComment`](../../constructor/reportResultAddComment/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MESSAGE_REQUIRED` | A non-empty list of IDs must be passed to id |
| 400 | `OPTION_INVALID` | Invalid option selected |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Layer history

* [Layer 189](../../layer/189/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Added
* [Layer 1](../../layer/1/README.md) : Added
