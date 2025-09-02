using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;

namespace ButtonTemplate
{
    /// <summary>
    /// Interaction logic for MainWindow.xaml
    /// </summary>
    public partial class MainWindow : Window
    {
        private bool operatorEmpty = true;
        private string operatorValue = String.Empty;

        public MainWindow()
        {
            InitializeComponent();
        }

        private void myButton_Click(object sender, RoutedEventArgs e)
        {

        }

        private void Cifra_PreviewMouseDown(object sender, MouseButtonEventArgs e)
        {
            Button button = (Button)sender;
            DragDrop.DoDragDrop(button, button.Content, DragDropEffects.Copy);

            string c = button.Content.ToString();

            if (c == "+" || c == "-")
            {
                operatorValue = c;
                operatorEmpty = false;
            }
        }

        private void Operand_Drop(object sender, DragEventArgs e)
        {
            int numOfElements = Int32.Parse((string)e.Data.GetData(DataFormats.Text));            
            WrapPanel grid = (WrapPanel)sender;
            int numOfChild = grid.Children.Count;

            if (numOfChild > 0)
                grid.Children.RemoveRange(0, numOfChild);

            lblInfo.Content = String.Format("Sender: {0}\nSource: {1}\nOriginal Source: {2}", sender.ToString(), e.Source.ToString(), e.OriginalSource.ToString());

            for (int i = 0; i < numOfElements; i++)
            {
                Rectangle rect = new Rectangle();
                rect.Margin = new Thickness(2);
                rect.Height = 30;
                rect.Width = 20;
                rect.Fill = Brushes.Red;
                grid.Children.Add(rect);
            }

            if (!operatorEmpty)
            {
                int lOperand = leftOperand.Children.Count;
                int rOperand = rightOperand.Children.Count;

                numOfChild = result.Children.Count;

                if (numOfChild > 0)
                    result.Children.RemoveRange(0, numOfChild);

                switch (operatorValue)
                {
                    case "+":
                        numOfElements = lOperand + rOperand;
                        break;
                    case "-":
                        numOfElements = Math.Abs(lOperand - rOperand);
                        break;
                }

                for (int i = 0; i < numOfElements; i++)
                {
                    Rectangle rect = new Rectangle();
                    rect.Margin = new Thickness(2);
                    rect.Height = 30;
                    rect.Width = 20;
                    rect.Fill = Brushes.Red;
                    result.Children.Add(rect);
                }
            }
        }

        private void Operand_DragOver(object sender, DragEventArgs e)
        {
            string content = ((string)e.Data.GetData(DataFormats.Text));

            if (content == "+" || content == "-")
                e.Effects = DragDropEffects.None;
        }

        private void Operator_Drop(object sender, DragEventArgs e)
        {
            operatorValue = ((string)e.Data.GetData(DataFormats.Text));
            operacija.Content = operatorValue;
            //if (leftOperand.Children.Count > 0 || rightOperand.Children.Count > 0)
            //{
                int lOperand = leftOperand.Children.Count;
                int rOperand = rightOperand.Children.Count;
                int numOfElements = 0;

                result.Children.RemoveRange(0, result.Children.Count);

                switch (operatorValue)
                {
                    case "+":
                        numOfElements = lOperand + rOperand;
                        break;
                    case "-":
                        numOfElements = Math.Abs(lOperand - rOperand);
                        break;
                }

                for (int i = 0; i < numOfElements; i++)
                {
                    Rectangle rect = new Rectangle();
                    rect.Margin = new Thickness(2);
                    rect.Height = 30;
                    rect.Width = 20;
                    rect.Fill = Brushes.Red;
                    result.Children.Add(rect);
                }
           // }
        }

        private void Operator_DragOver(object sender, DragEventArgs e)
        {
            string content = ((string)e.Data.GetData(DataFormats.Text));

            if (content != "+" && content != "-")
                e.Effects = DragDropEffects.None;

        }
    }
}
