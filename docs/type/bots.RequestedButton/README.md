[Overview](../../README.md) / [Types](../../types.md) / [bots](../../types.md#bots) / RequestedButton

# bots.RequestedButton

Contains the Mini App request ID generated when a bot prepares a peer request button, see here for more info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/bots.RequestedButton/](https://tl.liveproto.dev/type/bots.RequestedButton/)
* Telegram docs : [core.telegram.org/type/bots.RequestedButton](https://core.telegram.org/type/bots.RequestedButton)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`bots.requestedButton`](../../constructor/bots.requestedButton/README.md) | `#f13bbcd7` | Contains the request ID a bot should pass to a Mini App after preparing a peer request button with bots.requestWebViewButton, see here for more info |

## Signature

```tl
bots.requestedButton#f13bbcd7 webapp_req_id:string = bots.RequestedButton;
```

## Used by

### Returned by 1

[`bots.requestWebViewButton`](../../method/bots.requestWebViewButton/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
