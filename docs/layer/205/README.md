[Overview](../../README.md) / [Layers](../../layers.md) / Layer 205

# Layer 205

Compared with layer 204

* Date : 2025-06-27
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/06db13a0ab703aee5323052ae63ec196d9604f2b/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 204](../../layer/204/README.md)
* Next : [Layer 206](../../layer/206/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/205/](https://tl.liveproto.dev/layer/205/)

## Methods `+3 ~2 -1`

### Added 3

```diff
+ account.toggleNoPaidMessagesException#fe2eda76 flags:# refund_charged:flags.0?true require_payment:flags.2?true parent_peer:flags.1?InputPeer user_id:InputUser = Bool;
+ messages.appendTodoList#21a61057 peer:InputPeer msg_id:int list:Vector<TodoItem> = Updates;
+ messages.toggleTodoCompleted#d3e03124 peer:InputPeer msg_id:int completed:Vector<int> incompleted:Vector<int> = Updates;
```

[`account.toggleNoPaidMessagesException`](../../method/account.toggleNoPaidMessagesException/README.md) , [`messages.appendTodoList`](../../method/messages.appendTodoList/README.md) , [`messages.toggleTodoCompleted`](../../method/messages.toggleTodoCompleted/README.md)

### Changed 2

```diff
- account.getPaidMessagesRevenue#f1266f38 user_id:InputUser = account.PaidMessagesRevenue;
+ account.getPaidMessagesRevenue#19ba4a67 flags:# parent_peer:flags.0?InputPeer user_id:InputUser = account.PaidMessagesRevenue;
- messages.getSponsoredMessages#9bd2f439 peer:InputPeer = messages.SponsoredMessages;
+ messages.getSponsoredMessages#3d6ce850 flags:# peer:InputPeer msg_id:flags.0?int = messages.SponsoredMessages;
```

[`account.getPaidMessagesRevenue`](../../method/account.getPaidMessagesRevenue/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md)

### Removed 1

```diff
- account.addNoPaidMessagesException#6f688aa7 flags:# refund_charged:flags.0?true user_id:InputUser = Bool;
```

## Constructors `+7 ~4`

### Added 7

```diff
+ inputMediaTodo#9fc55fde todo:TodoList = InputMedia;
+ messageActionTodoAppendTasks#c7edbc83 list:Vector<TodoItem> = MessageAction;
+ messageActionTodoCompletions#cc7c5c89 completed:Vector<int> incompleted:Vector<int> = MessageAction;
+ messageMediaToDo#8a53b014 flags:# todo:TodoList completions:flags.0?Vector<TodoCompletion> = MessageMedia;
+ todoCompletion#4cc120b7 id:int completed_by:long date:int = TodoCompletion;
+ todoItem#cba9a52f id:int title:TextWithEntities = TodoItem;
+ todoList#49b92a26 flags:# others_can_append:flags.0?true others_can_complete:flags.1?true title:TextWithEntities list:Vector<TodoItem> = TodoList;
```

[`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`messageActionTodoAppendTasks`](../../constructor/messageActionTodoAppendTasks/README.md) , [`messageActionTodoCompletions`](../../constructor/messageActionTodoCompletions/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`todoCompletion`](../../constructor/todoCompletion/README.md) , [`todoItem`](../../constructor/todoItem/README.md) , [`todoList`](../../constructor/todoList/README.md)

### Changed 4

```diff
- messages.sponsoredMessages#c9ee1d87 flags:# posts_between:flags.0?int messages:Vector<SponsoredMessage> chats:Vector<Chat> users:Vector<User> = messages.SponsoredMessages;
+ messages.sponsoredMessages#ffda656d flags:# posts_between:flags.0?int start_delay:flags.1?int between_delay:flags.2?int messages:Vector<SponsoredMessage> chats:Vector<Chat> users:Vector<User> = messages.SponsoredMessages;
- messageService#d3d28540 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true reactions_are_possible:flags.9?true silent:flags.13?true post:flags.14?true legacy:flags.19?true id:int from_id:flags.8?Peer peer_id:Peer reply_to:flags.3?MessageReplyHeader date:int action:MessageAction reactions:flags.20?MessageReactions ttl_period:flags.25?int = Message;
+ messageService#7a800e0a flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true reactions_are_possible:flags.9?true silent:flags.13?true post:flags.14?true legacy:flags.19?true id:int from_id:flags.8?Peer peer_id:Peer saved_peer_id:flags.28?Peer reply_to:flags.3?MessageReplyHeader date:int action:MessageAction reactions:flags.20?MessageReactions ttl_period:flags.25?int = Message;
- monoForumDialog#64407ea7 flags:# unread_mark:flags.3?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_reactions_count:int draft:flags.1?DraftMessage = SavedDialog;
+ monoForumDialog#64407ea7 flags:# unread_mark:flags.3?true nopaid_messages_exception:flags.4?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_reactions_count:int draft:flags.1?DraftMessage = SavedDialog;
- sponsoredMessage#4d93a990 flags:# recommended:flags.5?true can_report:flags.12?true random_id:bytes url:string title:string message:string entities:flags.1?Vector<MessageEntity> photo:flags.6?Photo media:flags.14?MessageMedia color:flags.13?PeerColor button_text:string sponsor_info:flags.7?string additional_info:flags.8?string = SponsoredMessage;
+ sponsoredMessage#7dbf8673 flags:# recommended:flags.5?true can_report:flags.12?true random_id:bytes url:string title:string message:string entities:flags.1?Vector<MessageEntity> photo:flags.6?Photo media:flags.14?MessageMedia color:flags.13?PeerColor button_text:string sponsor_info:flags.7?string additional_info:flags.8?string min_display_duration:flags.15?int max_display_duration:flags.15?int = SponsoredMessage;
```

[`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`monoForumDialog`](../../constructor/monoForumDialog/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md)

## Types `+3`

### Added 3

[`TodoCompletion`](../../type/TodoCompletion/README.md) , [`TodoItem`](../../type/TodoItem/README.md) , [`TodoList`](../../type/TodoList/README.md)
