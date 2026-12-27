[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / JoinChatBotResult

# JoinChatBotResult

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/JoinChatBotResult/](https://tl.liveproto.dev/type/JoinChatBotResult/)
* Telegram docs : [core.telegram.org/type/JoinChatBotResult](https://core.telegram.org/type/JoinChatBotResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`joinChatBotResultApproved`](../../constructor/joinChatBotResultApproved/README.md) | `#ae152a69` |  |
| [`joinChatBotResultDeclined`](../../constructor/joinChatBotResultDeclined/README.md) | `#0efa0194` |  |
| [`joinChatBotResultQueued`](../../constructor/joinChatBotResultQueued/README.md) | `#98a3a840` |  |
| [`joinChatBotResultWebView`](../../constructor/joinChatBotResultWebView/README.md) | `#d6e3b813` |  |

## Signature

```tl
joinChatBotResultApproved#ae152a69 = JoinChatBotResult;
joinChatBotResultDeclined#efa0194 = JoinChatBotResult;
joinChatBotResultQueued#98a3a840 = JoinChatBotResult;
joinChatBotResultWebView#d6e3b813 url:string = JoinChatBotResult;
```

## Used by

### Accepted by 1

[`bots.setJoinChatResults`](../../method/bots.setJoinChatResults/README.md)

### Contained in 1

[`updateJoinChatWebViewDecision`](../../constructor/updateJoinChatWebViewDecision/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Added
