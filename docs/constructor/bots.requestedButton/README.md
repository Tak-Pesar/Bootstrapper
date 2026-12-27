[Overview](../../README.md) / [Constructors](../../constructors.md) / [bots](../../constructors.md#bots) / requestedButton

# bots.requestedButton

Contains the request ID a bot should pass to a Mini App after preparing a peer request button with [bots.requestWebViewButton](../../method/bots.requestWebViewButton/README.md), see here for more info

```tl
bots.requestedButton#f13bbcd7 webapp_req_id:string = bots.RequestedButton;
```

* ID : `#f13bbcd7`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/bots.requestedButton/](https://tl.liveproto.dev/constructor/bots.requestedButton/)
* Telegram docs : [core.telegram.org/constructor/bots.requestedButton](https://core.telegram.org/constructor/bots.requestedButton)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `webapp_req_id` | `string` | Required | Mini App request ID, to be passed by the bot to the Mini App and then back to [bots.getRequestedWebViewButton](../../method/bots.getRequestedWebViewButton/README.md) and [messages.sendBotRequestedPeer](../../method/messages.sendBotRequestedPeer/README.md) |

## Type

[`bots.RequestedButton`](../../type/bots.RequestedButton/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
