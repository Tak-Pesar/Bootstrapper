[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputChannel

# inputChannel

Represents a channel

```tl
inputChannel#f35aec28 channel_id:long access_hash:long = InputChannel;
```

* ID : `#f35aec28`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputChannel/](https://tl.liveproto.dev/constructor/inputChannel/)
* Telegram docs : [core.telegram.org/constructor/inputChannel](https://core.telegram.org/constructor/inputChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel_id` | `long` | Required | Channel ID |
| `access_hash` | `long` | Required | Access hash taken from the channel constructor |

## Type

[`InputChannel`](../../type/InputChannel/README.md)

Other constructors of this type : [`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md)

## Related

[`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputStickerSetEmojiChannelDefaultStatuses`](../../constructor/inputStickerSetEmojiChannelDefaultStatuses/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
