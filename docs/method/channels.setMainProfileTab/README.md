[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / setMainProfileTab

# channels.setMainProfileTab

Changes the main profile tab of a channel, see here for more info

```tl
channels.setMainProfileTab#3583fcb1 channel:InputChannel tab:ProfileTab = Bool;
```

* ID : `#3583fcb1`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.setMainProfileTab/](https://tl.liveproto.dev/method/channels.setMainProfileTab/)
* Telegram docs : [core.telegram.org/method/channels.setMainProfileTab](https://core.telegram.org/method/channels.setMainProfileTab)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel |
| `tab` | [`ProfileTab`](../../type/ProfileTab/README.md) | Required | The tab to set as main tab |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
