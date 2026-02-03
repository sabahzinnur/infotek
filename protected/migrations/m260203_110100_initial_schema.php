<?php

class m260203_110100_initial_schema extends CDbMigration
{
	public function safeUp()
	{
        // Users
        $this->createTable('users', array(
            'id' => 'pk',
            'username' => 'string NOT NULL UNIQUE',
            'password' => 'string NOT NULL',
            'role' => 'string DEFAULT "user"',
        ));

        // Authors
        $this->createTable('authors', array(
            'id' => 'pk',
            'full_name' => 'string NOT NULL',
        ));

        // Books
        $this->createTable('books', array(
            'id' => 'pk',
            'title' => 'string NOT NULL',
            'year' => 'integer',
            'description' => 'text',
            'isbn' => 'string',
            'cover_image' => 'string',
        ));

        // Book Author Many-to-Many
        $this->createTable('book_author', array(
            'book_id' => 'integer NOT NULL',
            'author_id' => 'integer NOT NULL',
            'PRIMARY KEY (book_id, author_id)',
        ));
        $this->addForeignKey('fk_ba_book', 'book_author', 'book_id', 'books', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_ba_author', 'book_author', 'author_id', 'authors', 'id', 'CASCADE', 'CASCADE');

        // Subscriptions
        $this->createTable('subscriptions', array(
            'id' => 'pk',
            'author_id' => 'integer NOT NULL',
            'phone_number' => 'string NOT NULL',
        ));
        $this->addForeignKey('fk_sub_author', 'subscriptions', 'author_id', 'authors', 'id', 'CASCADE', 'CASCADE');

        // Seed default user (admin/admin)
        // Using bcrypt hash for 'admin'
        $hash = password_hash('admin', PASSWORD_BCRYPT);
        $this->insert('users', array(
            'username' => 'admin',
            'password' => $hash,
            'role' => 'user',
        ));
	}

	public function safeDown()
	{
        $this->dropTable('subscriptions');
        $this->dropTable('book_author');
        $this->dropTable('books');
        $this->dropTable('authors');
        $this->dropTable('users');
	}
}
